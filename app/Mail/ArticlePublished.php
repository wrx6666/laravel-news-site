<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Mail\Mailable;

class ArticlePublished extends Mailable
{
    public function __construct(public readonly Article $article) {}

    public function build(): self
    {
        return $this->subject('Новая статья на сайте «'.config('app.name').'»')
            ->view('emails.articles.published');
    }
}
