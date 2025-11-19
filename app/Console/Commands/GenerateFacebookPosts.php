<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Storage;
use Facebook\Facebook;

class GenerateFacebookPosts extends Command
{
    protected $signature = 'facebook';
    protected $description = 'Generate an engaging Supalytic-related post with an AI image and publish it to Facebook';

    public function handle()
    {
        $fileDirectory = 'files/';
        $topicsFile = $fileDirectory . 'fb-topics.json';
        $supalyticFile = $fileDirectory . 'supalytic.json';

        $this->info("Reading topics...");

        if (!Storage::exists($topicsFile)) {
            $this->error("File not found: {$topicsFile}");
            return;
        }

        if (!Storage::exists($supalyticFile)) {
            $this->error("File not found: {$supalyticFile}");
            return;
        }

        $topics = json_decode(Storage::get($topicsFile), true);
        $supalytic = json_decode(Storage::get($supalyticFile), true);

        if (empty($topics)) {
            $this->error("No topics found in fb-topics.json");
            return;
        }

        // Take the first topic
        $topic = array_shift($topics);
        $this->info("Generating Facebook post for: {$topic}");

        try {
            [$content, $imagePrompt] = $this->generateWithAI($topic, $supalytic['about']);

            $this->info("Generated Post: " . $content);

            // === Generate Image with OpenAI ===
            $imageResponse = OpenAI::images()->create([
                'model' => 'gpt-image-1',
                'prompt' => $imagePrompt,
                'size' => '1024x1024'
            ]);

            $imageUrl = $imageResponse->data[0]->url ?? null;

            if (!$imageUrl) {
                throw new Exception("Failed to generate image.");
            }

            $this->info("Generated Image URL: " . $imageUrl);

            // === Post to Facebook ===
            $fb = new Facebook([
                'app_id' => env('FACEBOOK_APP_ID'),
                'app_secret' => env('FACEBOOK_APP_SECRET'),
                'default_graph_version' => 'v19.0',
            ]);

            $pageId = env('FACEBOOK_PAGE_ID');
            $accessToken = env('FACEBOOK_PAGE_ACCESS_TOKEN');

            $response = $fb->post("/{$pageId}/photos", [
                'url' => $imageUrl,
                'caption' => $content,
            ], $accessToken);

            $graphNode = $response->getGraphNode();
            $this->info("Post published with image! ID: " . $graphNode['id']);

            // Save remaining topics
            Storage::put($topicsFile, json_encode($topics, JSON_PRETTY_PRINT));

        } catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }

    private function generateWithAI(string $topic, string $supalyticAbout): array
    {
        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => "You are a creative social media assistant. Write short, engaging Facebook posts about analytics and online marketing. Posts should be conversational, encourage engagement (e.g., ask a question), and always mention Supalytic naturally with https://supalytic.com. Also create an image prompt idea.",
                ],
                [
                    'role' => 'user',
                    'content' => "Topic: {$topic}\n\n
                    Context about Supalytic:\n
                    {$supalyticAbout}\n\n
                    Write a short Facebook post (max 80 words) and an image prompt for DALL·E to generate a professional social media image. 
                    Return JSON with keys: content, image_prompt",
                ],
            ],
            'response_format' => ['type' => 'json_object'],
        ]);

        $json = $response->choices[0]->message->content ?? '{}';
        $data = json_decode($json, true);

        $content = $data['content'] ?? "Check out Supalytic: https://supalytic.com";
        $imagePrompt = $data['image_prompt'] ?? "A clean data analytics dashboard with charts and graphs";

        return [$content, $imagePrompt];
    }
}
