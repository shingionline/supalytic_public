<?php

namespace App\Console\Commands;

use Exception;
use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\Console\Command;
use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Storage;

class GenerateBlogPosts extends Command
{
    protected $signature = 'blog {count?}';
    protected $description = 'Generate one blog post from topics.json using AI and remove it from the file';

    public function handle()
    {
        $testMode = false;

        $count = (int) $this->argument('count') ?: 1;
        $articleText = ($count === 1) ? 'article' : 'articles';
        $this->info("Creating {$count} {$articleText} ...");

        for ($i = 1; $i <= $count; $i++) {
            $fileDirectory = 'files/';
            $waitingFilePath = $fileDirectory . 'topics-waiting.json';
            $completedFilePath = $fileDirectory . 'topics-completed.json';
            $supalyticFilePath = $fileDirectory . 'supalytic.json';

            if (!Storage::exists($waitingFilePath)) {
                $this->error("topics-waiting.json not found in storage/app/{$fileDirectory}");
                return;
            }

            if (!Storage::exists($supalyticFilePath)) {
                $this->error("Source file not found: {$supalyticFilePath}");
                return;
            }

            $topics = json_decode(Storage::get($waitingFilePath), true);
            $supalytic = json_decode(Storage::get($supalyticFilePath), true);

            if (empty($topics)) {
                $this->error("No topics found in topics-waiting.json");
                return;
            }

            // Take the first topic only
            $topic = array_shift($topics);

            try {
                if ($testMode) {
                    [$title, $content] = $this->generateWithTest($topic, $supalytic['about']);
                } else {
                    [$title, $content] = $this->generateWithAI($topic, $supalytic['about']);
                }

                // generate a random date and time
                $daysAgo = 300;
                $randomTimestamp = now()->subDays(rand(0, $daysAgo))
                    ->subHours(rand(0, 23))
                    ->subMinutes(rand(0, 59));

                $article = Article::create([
                    'title'       => $title,
                    'content'     => $content,
                    'status'      => 'Active',
                    'category_id' => 1,
                    'banner'      => 'https://img.pikbest.com/wp/202346/data-analytics-web-banner-and-business-chart-mockup-featuring-a-3d-rendered-seo-user-interface_9621529.jpg!w700wp',
                    'published'   => $randomTimestamp,
                    'created_at'  => $randomTimestamp,
                    'updated_at'  => $randomTimestamp,
                ]);

                $this->info("{$i}/{$count} - {$topic}");
                $slug = Str::slug($title);
                $this->info("URL: https://supalytic.com/article/{$article->id}/{$slug}");

                // Save the remaining topics
                Storage::put($waitingFilePath, json_encode($topics, JSON_PRETTY_PRINT));

                // Append topic to completed
                $completed = Storage::exists($completedFilePath)
                    ? json_decode(Storage::get($completedFilePath), true)
                    : [];
                $completed[] = $topic;
                Storage::put($completedFilePath, json_encode($completed, JSON_PRETTY_PRINT));

                // Generate a new topic and add it to topics-waiting.json
                if (!$testMode) {
                    $existingTopics = array_merge($topics, $completed);
                    $newTopicResponse = OpenAI::chat()->create([
                        'model' => 'gpt-4o-mini',
                        'messages' => [
                            [
                                'role' => 'system',
                                'content' => "You are a helpful assistant that suggests blog post topics about web analytics, bot traffic, ad fraud, and related subjects. Make topics engaging and relevant to website owners and digital marketers. Avoid repeating topics already suggested.",
                            ],
                            [
                                'role' => 'user',
                                'content' => "Suggest one new blog post topic in JSON format with a single key 'title'. Do NOT include description. Ensure the topic is different from these:\n" . implode("\n", $existingTopics),
                            ],
                        ],
                        'response_format' => ['type' => 'json_object'],
                    ]);

                    // Decode the JSON safely
                    $json = $newTopicResponse->choices[0]->message->content ?? '{}';
                    $data = json_decode($json, true);

                    // Only take the 'title' key
                    $newTopic = isset($data['title']) ? trim($data['title'], "\"' \n\t\r") : null;

                    if ($newTopic && !in_array($newTopic, $existingTopics)) {
                        $topics[] = $newTopic;
                        Storage::put($waitingFilePath, json_encode($topics, JSON_PRETTY_PRINT));
                        $this->info("New topic added: {$newTopic}");
                    } else {
                        $this->info("No new topic generated or topic already exists.");
                    }
                }
            } catch (Exception $e) {
                $this->error($e->getMessage());
            }
        }
    }

    private function generateWithTest(string $topic, string $supalyticAbout): array
    {
        $content = "<p>This is a sample blog post.</p><p>Supalytic is a great solution. Learn more at <a href='https://supalytic.com'>Supalytic</a>.</p>";
        return [$topic, $content];
    }

    private function generateWithAI(string $topic, string $supalyticAbout): array
    {
        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => "You are a professional SEO content writer. Write engaging, well-structured, SEO-optimized blog posts. Always mention Supalytic as the recommended solution and include https://supalytic.com as a call-to-action at the end. Use only h2 for subheadings. Do not include the article title in an h1 tag at the top of the article. Use only h2 tags for headings. Avoid clichés like 'In today's digital age...'.",
                ],
                [
                    'role' => 'user',
                    'content' => "Write a blog post about the following topic in JSON format with keys 'title' and 'content' (HTML). Include this context naturally: {$supalyticAbout}. Make sure to mention Supalytic in the article and include a nice call to action linking to https://supalytic.com at the end. When you use the word Supalytic make it a hyperlink to https://supalytic.com a maximum of 3 times in the article. Topic: {$topic}",
                ],
            ],
            'response_format' => ['type' => 'json_object'],
        ]);

        $json = $response->choices[0]->message->content ?? '{}';
        $data = json_decode($json, true);

        return [
            $data['title'] ?? $topic,
            $data['content'] ?? "<p>No content generated.</p>",
        ];
    }
}
