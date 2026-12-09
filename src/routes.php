<?php

$url = $_SERVER['REQUEST_URI'];
$path = parse_url($url, PHP_URL_PATH);

if ($path !== '/') {
    $path = rtrim($path, '/');
}

if ($path === '/admin/create' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    render('admin/create', 'Сделать пост!');
    exit;
}
if ($path === '/admin/create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    var_dump($_POST);
    exit;
}

// POSTS
if (str_starts_with($path, '/post/')) {
    $slug = substr($path, strlen('/post/'));

    $post = get_post_by_slug($slug);

    if ($post !== null) {
        render('post', $post['title'], ['post' => $post]);
    } else {
        http_response_code(404);
        render('404', 'Страница не найдена');
    }

    exit;
}
//CATEGORY
if (str_starts_with($path, '/category/')) {
    $category = substr($path, strlen('/category/'));

    $posts = get_posts_by_category($category);

    if (!empty($posts)) {
        render('category', 'Категория: ' . $category, ['posts' => $posts, 'category' => $category]);
    } else {
        http_response_code(404);
        render('404', 'Страница не найдена');
    }

    exit;
}

switch ($path) {
    case '/':
        render('home', 'Главная страница');
        break;
    case '/about':
        render('about', 'О блоге');
        break;
    default:
        http_response_code(404);
        render('404', 'Страница не найдена');
        break;
}