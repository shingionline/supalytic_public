<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Article;
use App\Models\Category;
use App\Classes\ImageClass;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use App\Classes\AccountStatus;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return ($user->account != 'Admin') ? view('pages.not-authorised') : view('pages.admin-articles', compact('user'));
    }

    public function privacy()
    {
        return $this->article_page(1);
    }

    public function terms()
    {
        return $this->article_page(2);
    }

    public function returns()
    {
        return $this->article_page(3);
    }

    public function about()
    {
        return view('pages.about', ['heading' => 'About Us']);
    }

    public function contact()
    {
        return view('pages.about', ['heading' => 'Contact Us']);
    }

    public function content_image(Request $request)
    {
        try {

            $file = $request->file('file');

            $url = ImageClass::uploadOnly('content', $file);

            return response()->json([
                'success' => true,
                'location' => $url
            ]);

        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function article_page($id)
    {
        $article = Article::find($id);

        if (!$article) { return view('pages.error',['message' => 'Article not found']); }

        $category = BlogCategory::find($article->category_id);

        if (!$category) { return view('pages.error',['message' => 'Category not found']); }

        $isLogged = Auth::check();

        if ($isLogged) {
            $user = Auth::user();
            $isAdmin = ($user->account == 'Admin') ? true : false;
        } else {
            $isAdmin = false;
        }
        
        $status = $article->status;

        // allow inactive article to be viewed if user is admin
        return ($status == 'Active' || $isAdmin) ? 
        view('pages.article', compact('article','category')) : 
        view('pages.not-authorised');
    }

    public function article_info($id)
    {
        $article = Article::with('category')->find($id);
        return $article;
    }
    
    public function edit($id)
    {
        $user = Auth::user();
        $article = Article::find($id);

        return ($user->account == 'Admin') ? view('pages.edit-article', compact('id', 'user')) : view('pages.not-authorised');

    }

    public function save(Request $request)
    {
        try {

                $data = $request->all();

                $data = $data['article'];

                $article = Article::find($data['id']);

                $current_status = $article->status;
                $new_status = ($current_status == 'Incomplete') ? 'Inactive' : $current_status;

                $content = $data['content'];

                $article->category_id = $data['category_id'];
                $article->title = trim($data['title']);
                $article->content = $content;
                $article->status = $new_status;
                $article->url = $data['url'];
                $article->banner = 'https://marketing.com.au/wp-content/uploads/2015/11/web-analytics-tools-2000x1143.jpg';
                $article->published = date('Y-m-d H:i:s');
                $article->save();

                // return json response
                return response()->json([
                    'success' => true,
                    'message' => 'Article saved'
                ]);
                
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
            }
    }

    public function upload_banner(Request $request)
    {
        $article_id = $request->article_id;
        $file = $request->file('file');

        $url = ImageClass::uploadImage('banners', $file, 1000, 1000, 'article');

        $article = Article::find($article_id);
        $article->banner = $url;
        $article->save();

        return $url;
    }

    public function getnew(Request $request)
    {
        $limit = 20;

        $data = $request->all();

        switch ($data['status']) {
            case 1: $status = 'Incomplete'; break;
            case 2: $status = 'In Review'; break;
            case 3: $status = 'Inactive'; break;
            case 4: $status = 'Active'; break;
            case 5: $status = 'Scheduled'; break;
        }

        return Article::where('status', $status)->orderBy('created_at', 'desc')->take($limit)->get();
    }

    public function change_status(Request $request)
    {
        $data = $request->all();

        $new_status = ($data['status'] == 'Inactive') ? 'Active' : 'Inactive';

        $article = Article::find($data['article_id']);
        $article->status = $new_status;
        $article->save();

        return $new_status;
    }

    public function update_schedule(Request $request)
    {
        $data = $request->all();

        $date = $data['date'];

        $article = Article::find($data['article_id']);
        $article->scheduled = $date;
        $article->status = 'Scheduled';
        $article->save();

        return $date;
    }

    public function remove_schedule(Request $request)
    {
        $data = $request->all();

        $article_id = $data['article_id'];

        $article = Article::find($article_id);
        $article->scheduled = null;
        $article->status = 'Active';
        $article->save();

        return 'Schedule removed from article #' . $article_id;
    }

    public function new()
    {
        $user = Auth::user();

        $article = new Article;
        $article->save();

        return $article->id;
    }

    public function upload_image(Request $request)
    {
        $file = $request->file('file');

        $url = ImageClass::uploadResize('banners', $file, 1000, 1000, 'article');

        return json_encode(array('location' => $url));

    }

    public function arrayObject($array) {
        return json_decode(json_encode($array));
    }

}
