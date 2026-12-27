<?php


namespace App\Enum;

enum DocumentSourceType: string
{
    case Pdf = 'pdf';
    case Markdown = 'markdown';
    case Article = 'article';
}
