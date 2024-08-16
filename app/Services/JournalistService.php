<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Carbon\Carbon;
use App\Services\AI\OpenAiService;
use App\Services\WpApiService;
use App\Services\MetaService;
use App\Models\Journalist;
use App\Models\JournalistLink;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Illuminate\Support\Facades\File;
use App\Models\Post;
use App\Repositories\PostRepository;

class JournalistService
{
    private $openAiService = null;
    private $wpApiService = null;

    public function __construct(OpenAiService $openAiService, WpApiService $wpApiService, MetaService $metaService)
    {
        $this->openAiService = $openAiService;
        $this->wpApiService = $wpApiService;
        $this->metaService = $metaService;
    }

    public function rssFeeder($journalistName, $command)
    {
        // RSS (JournalistLinks)
        $journalist = Journalist::where('name', $journalistName)->first();
        // Fetch RSS feed from the journalist's RSS URL
        $rssUrl = $journalist->rss;

        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
        ])->get($rssUrl);

        $rssContent = $response->body();
        $rssXml = new \SimpleXMLElement($rssContent);
        $rssData = [
            'title' => (string) $rssXml->channel->title,
            'link' => (string) $rssXml->channel->link,
            'description' => (string) $rssXml->channel->description,
            'language' => (string) $rssXml->channel->language,
            'items' => []
        ];
        if (!$rssXml) {
            $command->comment('Failed to parse RSS XML.');
            return;
        }
        // Loop through each item in the RSS feed
        foreach ($rssXml->channel->item as $item) {
            $itemData = [
                'title' => (string) $item->title,
                'link' => (string) $item->link,
                'description' => (string) $item->description,
                'pubDate' => (string) $item->pubDate,
            ];

            // Save each RSS item data
            $rssData['items'][] = $itemData;

            // Create or update JournalistLink record in the database
            JournalistLink::updateOrCreate(
                [
                    'journalist_id' => $journalist->id,
                    'url' => $itemData['link'],
                    'is_new' => 1
                ],
                [
                    'title' => $itemData['title'],
                    'description' => $itemData['description'],
                    'published_at' => Carbon::parse($itemData['pubDate'])->format('Y-m-d H:i:s')
                ]
            );
            $command->info('Processed RSS item: ' . $itemData['link']);
        }
    }

    public function htmlFeeder($journalistId, $command)
    {
        // JournalistLink
        $journalistLinks = JournalistLink::where('journalist_id', $journalistId)->get();

        $nodeScript = base_path('public/webBrowser.js');
        foreach ($journalistLinks as $journalistLink) {
            $process_html = new Process(['node', $nodeScript, $journalistLink->url, 'html']);
            $process_html->setTimeout(180);
            $process_html->run();

            if (!$process_html->isSuccessful()) {
                $command->comment('Failed to process HTML for URL: ' . $journalistLink->url);
                $journalistLink->is_error = 1;
                $journalistLink->save();
                continue;
            }

            $html = $process_html->getOutput();

            // Update link record in the database
            $meta = MetaService::getFrom($html);
            $directory = base_path('contents/' . $journalistLink->journalist_id);
            $file = $directory . '/' . $journalistLink->id . '.html';

            // Ellenőrizzük, hogy a könyvtár létezik-e, és ha nem, akkor hozzuk létre
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            File::put($file, $html);

            $journalistLink->title = $meta["title"];
            $journalistLink->description = $meta["description"];
            $journalistLink->keywords = $meta["keywords"];
            $journalistLink->html = 'contents/' . $journalistLink->journalist_id . '/' . $journalistLink->id . '.html';
            $journalistLink->is_new = 1;
            if ($journalistLink->image == "") {
                $journalistLink->image = $meta["image"];
            }
            $journalistLink->video = $meta["video"];
            $journalistLink->audio = $meta["audio"];
            $journalistLink->save();

            $command->info('Processed HTML for URL: ' . $journalistLink->url);
        }
    }

    public function plainTextFeeder($journalistId, $command)
    {
        // JournalistLink
        $journalistLinks = JournalistLink::where('journalist_id', $journalistId)->get();

        $nodeScript = base_path('public/webBrowser.js');
        foreach ($journalistLinks as $journalistLink) {
            $process_plaintext = new Process(['node', $nodeScript, $journalistLink->url, 'plaintext']);
            $process_plaintext->setTimeout(180);
            $process_plaintext->run();

            if (!$process_plaintext->isSuccessful()) {
                $command->comment('Failed to process plaintext for URL: ' . $journalistLink->url);
                $journalistLink->is_error = 1;
                $journalistLink->save();
                continue;
            }

            $plaintext = $process_plaintext->getOutput();

            $directory = base_path('contents/' . $journalistLink->journalist_id);
            $file = $directory . '/' . $journalistLink->id . '.txt';

            // Ellenőrizzük, hogy a könyvtár létezik-e, és ha nem, akkor hozzuk létre
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            File::put($file, $plaintext);

            $journalistLink->plaintext = 'contents/' . $journalistLink->journalist_id . '/' . $journalistLink->id . '.txt';
            $journalistLink->save();

            $command->info('Processed plaintext for URL: ' . $journalistLink->url);
        }
    }

    public function gptFeeder($command)
    {
        $openAiService = new \App\Services\AI\OpenAiService();

        // Elérhető modellek listázása
        try {
            $models = $openAiService->listModels();
        } catch (\Exception $e) {
            $command->comment('Failed to retrieve models: ' . $e->getMessage());
            return;
        }
        //dd($models);
        if (!in_array('gpt-4-turbo', $models)) {
            $command->comment('Model M4J-GPT is not available. Available models: ' . implode(', ', $models));
            return;
        }

        // JournalistLink -> Post
        $journalistLinks = JournalistLink::where('is_new', 1)->get();
        foreach ($journalistLinks as $journalistLink) {
            $command->info('Processing GPT for URL: ' . $journalistLink->url);
            $plaintext = file_get_contents(base_path($journalistLink->plaintext));
            $plaintext = preg_replace('/\s+/', ' ', $plaintext);

            try {
                $prompt = file_get_contents(base_path('Prompts/Gpt.txt'));
                dd($prompt);
                $prompt = str_replace("[TITLE]",$journalistLink->title,$prompt);
                $prompt = str_replace("[URL]",$journalistLink->url,$prompt);
                $prompt = str_replace("[CONTENT]",$plaintext,$prompt);
                $response = $this->openAiService->sendMessage(
                    'gpt-4-turbo',
                    trim($prompt),
                );

                if (isset($response['choices'][0]['message']['content'])) {
                    $response = $response['choices'][0]['message']['content'];
                    if (substr($response, 0, 3) === '"""' && substr($response, -3) === '"""') {
                        $response = substr($response, 3, -3);
                    }
                    $summary = json_decode($response);


                    //dump($response);

                    //dump($summary);

                    // Create a new post or update an existing one
                    $post = Post::updateOrCreate(
                        [
                            'journalist_link_id' => $journalistLink->id,
                        ],
                        [
                            'title' => $summary->title,
                            'content' => $summary->content,
                            'rank' => $summary->rank,
                            'categories' => $summary->categories,
                            'excerpt' => $summary->excerpt,
                            'description' => $summary->description,
                            'keywords' => $summary->keywords,
                            'image' => $journalistLink->image,
                            'video' => $journalistLink->video,
                            'audio' => $journalistLink->audio,
                            'is_new' => 1,
                            'author_id' => 1,
                            'wp_post_id' => 0,
                        ]
                    );

                    // Mark the journalist link as processed
                    $journalistLink->is_new = 0;
                    $journalistLink->save();

                    $command->info('Processed GPT for URL: ' . $journalistLink->url);
                } else {
                    $command->comment('GPT response did not contain a summary for URL: ' . $journalistLink->url);
                    $journalistLink->is_error = 1;
                    $journalistLink->save();
                }
            } catch (\Exception $e) {
                $command->comment('Error processing GPT for URL: ' . $journalistLink->url . ' - ' . $e->getMessage());
                $journalistLink->is_error = 1;
                $journalistLink->save();
            }
        }
    }

    public function wpFeeder($command)
    {
        // Post -> Meta4.hu
        $posts = Post::where('is_new', 1)->get();

        foreach ($posts as $post) {
            // Publish each new post to Meta4
            $command->info('Publishing post to Meta4: ' . $post->title);

            $client = new Client();

            // URL of the WordPress REST API endpoint
            $url = 'https://meta4.hu/wp-json/wp/v2/posts';
            $categories = explode(',',$post->categories);
            // JSON data to be sent in the request
            $data = [
                'title' => [
                    'raw' => $post->title
                ],
                'content' => [
                    'raw' => $post->content
                ],
                'excerpt' => [
                    'raw' => $post->excerpt
                ],
                'status' => 'publish',
                'date' => Carbon::now()->toIso8601String(),
                'date_gmt' => Carbon::now('UTC')->toIso8601String(),
                'password' => '',
                'author' => 1,
                'featured_media' => 0,
                'comment_status' => 'open',
                'ping_status' => 'open',
                'sticky' => false,
                'template' => '',
                'format' => 'standard',
                'categories' => $categories,
                'rank_math_title' => $post->title,
                'rank_math_description' => $post->description,
                'rank_math_focus_keyword' => $post->keywords,
                'fifu_image_url' => $post->image,
                'fifu_image_alt' => $post->title
            ];

            try {
                $response = $client->post($url, [
                    'auth' => ['H3nz3L', '@MeTa123456'],
                    'json' => $data
                ]);

                $responseBody = json_decode($response->getBody(), true);
                $post->wp_post_id = $responseBody['id'];
                $post->is_new = 0;
                $post->save();
                $command->info('Post published successfully: ' . $responseBody['id']);
            } catch (\Exception $e) {
                $post->is_error = 1;
                $post->save();
                $command->comment('Error creating post: ' . $e->getMessage());
            }
        }
    }
}
