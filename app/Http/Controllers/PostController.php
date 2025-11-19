<?php

namespace App\Http\Controllers;

use ZipArchive;
use App\Models\Post;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    protected $disk;
    protected $filesystem;

    public function __construct()
    {
        $this->disk = Storage::disk('local');
    }

    public function upload(Request $request)
    {
        try {

            $data = $request->all();
            $category_id = $data['category_id'];
            $status = $data['status'];

            $uploaded = 0;
            $file = $request->file('file');
            $file_name = $file->getClientOriginalName();

            $this->disk->putFileAs('files', $file, $file_name);

            $directory_name = str_replace('.zip', '', $file_name);
            
            // check if directory exists
            if ($this->disk->exists('files/'.$directory_name)) {
                $this->disk->deleteDirectory('files/'.$directory_name);
                $this->disk->makeDirectory('files/'.$directory_name);
            } else {
                $this->disk->makeDirectory('files/'.$directory_name);
            }

            // extract files
            $zip = new ZipArchive;
            $zip->open($this->disk->path('files/'.$file_name));
            $zip->extractTo($this->disk->path('files/'.$directory_name));
            $zip->close();

            $directories = $this->getDirectories($directory_name);

            // loop and process
            foreach ($directories as $folder) {

                // get title
                $title = str_replace('files/'.$directory_name.'/', '', $folder);
                $title = explode(']', $folder);
                $title = $title[1];
                $title = $this->formatTitle($title);

                // set content file
                $content_file = $folder.'/content.html';

                $existing_article = Article::where('title', $title)->first();

                // check if content file exists
                if (empty($existing_article) and $this->disk->exists($content_file)) {
                
                    $content = $this->disk->get($content_file);
                    $content = $this->formatContent($content);

                    $this->createArticle($title, $content, $category_id, $status);

                    $uploaded++;
                }
            }

            // clean up
            $this->disk->deleteDirectory('files/'.$directory_name);
            $this->disk->delete('files/'.$file_name);

            $message = ($uploaded == 1) ? ' article created' : ' articles created';

            // successful response
            return response()->json([
                'success' => true,
                'message' => $uploaded.$message,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }

    }

    protected function getDirectories($directory_name) 
    {
        return $this->disk->directories('files/'.$directory_name);
    }

    protected function formatContent($content) 
    {
        $content = preg_replace('/<h1[^>]*>([\s\S]*?)<\/h1[^>]*>/', '', $content);
        $content = str_replace('<h2>Introduction</h2>', '', $content);
        $content = str_replace('. ', '.</p><p>', $content);
        $content = str_replace('<h3>', '<p><b>', $content);
        $content = str_replace('</h3>', '</b></p>', $content);
        $content = preg_replace('/<img[^>]+\>/i', '', $content);

        return $content;
    }

    protected function formatTitle($title) 
    {
        $title = ltrim($title, '-');
        $title = str_replace('-', ' ', $title);
        $title = ucwords($title);
        $title = str_replace('How To Hire A ', 'How to Hire a ', $title);
        $title = trim($title);

        return $title;
    }

    protected function getService($title) 
    {
        $service = str_replace('How to Hire a Freelance ', '', $title);

        return trim($service);
    }

    protected function createArticle($title, $content, $category_id, $status)
    {
        $user = Auth::user();

        Article::create([
            'user_id' => $user->id,
            'title'   => $title,
            'status'  => $status,
            'content' => $content,
            'category_id' => $category_id,
            'url' => '/',
            'banner' => 'https://supalytic.s3.'.env('AWS_BUCKET').'.com/banners/27Md7RbvDxDjzNqyZHiEBlZOlcYg2OARg648y07M.jpg'
        ]);
    }

    protected function renameDirectories($directories) 
    {
        foreach ($directories as $folder) {

            $new_folder = str_replace('/', '-', $folder);
            $new_folder = str_replace(' ', '-', $folder);
            try {
                $this->disk->move($folder, $new_folder);
            } catch (\Exception $e) {
                $message = $e->getMessage();
                return $message;
            }
        }
    }

    // get article from wordpress
    public function index()
    {
        $posts = Post::where('post_type', 'post')
                ->where('post_status', 'publish')
                ->get();

        foreach ($posts as $post) {

            $title = $post->post_title;

            $content = $post->post_content;

            $title = $this->formatTitle($title);

            $content = $this->formatContent($content);

            $this->createArticle($title, $content, 13, 'Active');

            $post->delete();
        }

        echo "<h1>Posts imported (" . count($posts) . ")</h1>";
    }
}
