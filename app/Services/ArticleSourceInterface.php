<?php

namespace App\Services;

interface ArticleSourceInterface
{
    public function getName(): string;

    public function fetchArticles(string $query): array;
}
