<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Repositories\PostRepository;
use Exception;
use GuzzleHttp\Client;
use Carbon\Carbon;

class WpApiService
{
    private $postRepository;
    private $wpApi;

    public function setPostRepository(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;

        if (is_null($this->wpApi)) {
            $this->wpApi = [
                "url" => env('WP_API_URL'),
                "username" => env('WP_API_EMAIL'),
                "password" => env('WP_API_PASSWORD')
            ];
        }
    }

    /**
     * Sync a post with the WordPress API.
     *
     * @param int $id The ID of the post to sync.
     * @return array The response from the WordPress API.
     * @throws Exception If there is an error with the request.
     */
    public function postSync($id)
    {
        $post = $this->postRepository->getById($id);

        if (!$post) {
            throw new Exception("Post not found");
        }

        $client = new Client();

        // URL of the WordPress REST API endpoint
        $url = 'https://meta4.hu/wp-json/wp/v2/posts';

        // JSON data to be sent in the request
        $data = [
            'title' => [
                'raw' => 'My New Post'
            ],
            'content' => [
                'raw' => 'This is the content of my new post.'
            ],
            'excerpt' => [
                'raw' => 'This is the content of my new post.'
            ],
            'status' => 'publish',
            'date' => Carbon::now(),
            'date_gmt' => Carbon::now('UTC'),
            'password' => '',
            'author' => 1,
            'featured_media' => 0,
            'comment_status' => 'open',
            'ping_status' => 'open',
            'sticky' => false,
            'template' => '',
            'format' => 'standard',
            'meta' => [
                'footnotes' => ''
            ],
            'categories' => [50],
            'tags' => [],
            'rank_math_title' => 'My SEO Title',
            'rank_math_description' => 'My SEO Description',
            'rank_math_focus_keyword' => 'SEO Keyword'
        ];

        try {
            $response = $client->post($url, [
                'auth' => ['H3nz3L', '@MeTa123456'],
                'json' => $data
            ]);
            $responseBody = json_decode($response->getBody(), true);

            return $responseBody->getContents();
        } catch (Exception $e) {
            return response()->json(['error' => 'Error creating post: ' . $e->getMessage()], 500);
        }
    }
}
