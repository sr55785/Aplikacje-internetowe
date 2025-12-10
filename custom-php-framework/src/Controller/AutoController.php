<?php
namespace App\Controller;

use App\Exception\NotFoundException;
use App\Model\Samochody;
use App\Service\Router;
use App\Service\Templating;

class AutoController
{
    public function indexAction(Templating $templating, Router $router): ?string
    {
        $items = Samochody::findAll();
        $html = $templating->render('auto/index.html.php', [
            'items' => $items,
            'router' => $router,
        ]);
        return $html;
    }

    public function createAction(?array $requestAuto, Templating $templating, Router $router): ?string
    {
        if ($requestAuto) {
            $item = Samochody::fromArray($requestAuto);
            // @todo missing validation
            $item->save();

            $path = $router->generatePath('auto-index');
            $router->redirect($path);
            return null;
        } else {
            $item = new Samochody();
        }

        $html = $templating->render('auto/create.html.php', [
            'item' => $item,
            'router' => $router,
        ]);
        return $html;
    }

    public function editAction(int $itemId, ?array $requestAuto, Templating $templating, Router $router): ?string
    {
        $item = Samochody::find($itemId);
        if (! $item) {
            throw new NotFoundException("Missing auto with id $itemId");
        }

        if ($requestAuto) {
            $item->fill($requestAuto);
            // @todo missing validation
            $item->save();

            $path = $router->generatePath('auto-index');
            $router->redirect($path);
            return null;
        }

        $html = $templating->render('auto/edit.html.php', [
            'item' => $item,
            'router' => $router,
        ]);
        return $html;
    }

    public function showAction(int $itemId, Templating $templating, Router $router): ?string
    {
        $item = Samochody::find($itemId);
        if (! $item) {
            throw new NotFoundException("Missing auto with id $itemId");
        }

        $html = $templating->render('auto/show.html.php', [
            'item' => $item,
            'router' => $router,
        ]);
        return $html;
    }

    public function deleteAction(int $itemId, Router $router): ?string
    {
        $item = Samochody::find($itemId);
        if (! $item) {
            throw new NotFoundException("Missing auto with id $itemId");
        }

        $item->delete();
        $path = $router->generatePath('auto-index');
        $router->redirect($path);
        return null;
    }
}
