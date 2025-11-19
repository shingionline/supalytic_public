<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use OpenAI\Laravel\Facades\OpenAI;

class ContactApi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'contact:api';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Extract business info with ChatGPT API';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $inputText = 'Business name is Supalytic. Our email address is email@example.com';

        $prompt = "Extract the business names and email addresses from the following text and format as csv:\n\n" . $inputText;

        $response = OpenAI::chat()->create([
            // 'model' => 'gpt-4',
            'model' => 'gpt-3.5-turbo',
            'prompt' => $prompt,
            'max_tokens' => 150,
            'temperature' => 0.3,
        ]);

        // Get the result from the response
        $extractedData = $response['choices'][0]['text'];

        // Output the extracted data
        $this->info($extractedData);
    }
}
