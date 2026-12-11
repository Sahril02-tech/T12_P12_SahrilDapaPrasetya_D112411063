<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', 'UsersController@getAppStatus');

$router->get('/hello-lumen', function () {
    return "<h1>Lumen</h1><p>Hi good developer, thank for using Lumen</p>";
});

$router->get('/hello-lumen/{name}', function ($name) {
    return "<h1>Lumen</h1><p>Hi <b>" . $name . "</b>, thank for using Lumen</p>";
});

$router->get('/scores', ['middleware' => 'login', function () {
    return "<h1>Selamat</h1><p>Nilai anda 100</p>";
}]);

$router->get('/users', 'UsersController@getAllUsers');
$router->get('/users/{userId}', 'UsersController@getUserById');

$router->group(['middleware' => ['auth']], function ($router){
    $router->get('/posts', 'PostsController@index');        // Read All
    $router->post('/posts', 'PostsController@store');       // Create
    $router->get('/post/{id}', 'PostsController@show');     // Read Detail
    $router->put('/post/{id}', 'PostsController@update');   // Update
    $router->delete('/post/{id}', 'PostsController@destroy');// Delete

    // Products (Tantangan Rest CRUD + Authentication)
    $router->get('/products', 'ProductsController@index');
    $router->post('/products', 'ProductsController@store');
    $router->get('/product/{id}', 'ProductsController@show');
    $router->put('/product/{id}', 'ProductsController@update');
    $router->delete('/product/{id}', 'ProductsController@destroy');

    $router->post('/post/{postId}/comments', 'CommentsController@store');

    $router->post('/profiles', 'ProfilesController@store');
});


$router->get('/categories', 'ChallengeController@getCategories');

$router->post('/categories', 'ChallengeController@createCategory');
$router->get('/categories/create', 'ChallengeController@createCategory');

$router->get('/products/search', 'ChallengeController@searchProducts');

$router->put('/customers/{id}', 'ChallengeController@updateCustomer');
$router->get('/customers/update/{id}', 'ChallengeController@updateCustomer');

$router->get('/orders/paid', 'ChallengeController@getPaidOrders');

$router->delete('/comments/{id}', 'ChallengeController@deleteComment');
$router->get('/comments/delete/{id}', 'ChallengeController@deleteComment');

$router->get('/students', 'StudentsController@index');
$router->post('/students', 'StudentsController@store');
$router->get('/students/{id}', 'StudentsController@show');
$router->put('/students/{id}', 'StudentsController@update');
$router->delete('/students/{id}', 'StudentsController@destroy');

// authentication
$router->group(['prefix' => 'auth'], function () use ($router) {
    // Matches "/auth/register"
    $router->post('/register', 'AuthController@register');
    $router->post('/login', 'AuthController@login');
});

// Route Public User (Tanpa middleware auth)
//$router->group(['prefix' => 'public', 'namespace' => 'Public'], function () use ($router) {
//    $router->get('/posts', 'PostsController@index');
//    $router->get('/post/{postID}', 'PostsController@show');
//    $router->post('/posts', 'PostsController@create');
// });

$router->get('/public/posts', 'PublicController\PostsController@index');
$router->get('/public/post/{id}', 'PublicController\PostsController@show');
$router->get('/public/post/{postId}/comments', 'CommentsController@getByPost');

// profile routing
$router->get('/profile/{userId}', 'ProfilesController@show');
$router->get('/profile/image/{imageName}', 'ProfilesController@image');
$router->get('/post/image/{imageName}', 'PostsController@image');