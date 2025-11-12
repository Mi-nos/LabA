<?php

namespace App\Controller;

use App\Exception\NotFoundException;
use App\Model\Pub;
use App\Service\Router;
use App\Service\Templating;

class PubController
{
    public function indexAction(Templating $templating, Router $router): ?string
    {
        $posts = Pub::findAll();
        $html = $templating->render('pub/index.html.php', [
            'posts' => $posts,
            'router' => $router,
        ]);
        return $html;
    }

    public function createAction(?array $requestPost, Templating $templating, Router $router): ?string
    {
        if ($requestPost) {
            $post = Pub::fromArray($requestPost);
            // @todo missing validation
            $post->save();

            $path = $router->generatePath('pub-index');
            $router->redirect($path);
            return null;
        } else {
            $post = new Pub();
        }

        $html = $templating->render('pub/create.html.php', [
            'post' => $post,
            'router' => $router,
        ]);
        return $html;
    }

    public function editAction(int $postId, ?array $requestPost, Templating $templating, Router $router): ?string
    {
        $post = Pub::find($postId);
        if (! $post) {
            throw new NotFoundException("Missing post with id $postId");
        }

        if ($requestPost) {
            $post->fill($requestPost);
            // @todo missing validation
            $post->save();

            $path = $router->generatePath('pub-index');
            $router->redirect($path);
            return null;
        }

        $html = $templating->render('pub/edit.html.php', [
            'post' => $post,
            'router' => $router,
        ]);
        return $html;
    }

    public function showAction(int $postId, Templating $templating, Router $router): ?string
    {
        $post = Pub::find($postId);
        if (! $post) {
            throw new NotFoundException("Missing post with id $postId");
        }

        $html = $templating->render('pub/show.html.php', [
            'post' => $post,
            'router' => $router,
        ]);
        return $html;
    }

    public function deleteAction(int $postId, Router $router): ?string
    {
        $post = Pub::find($postId);
        if (! $post) {
            throw new NotFoundException("Missing post with id $postId");
        }

        $post->delete();
        $path = $router->generatePath('pub-index');
        $router->redirect($path);
        return null;
    }
}