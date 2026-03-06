<?php

namespace App\Controller;

use App\Application\Dashboard\Query\GetDashboardPageHandler;
use App\Application\Dashboard\Query\GetDashboardPageQuery;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'dashboard_index', methods: ['GET'])]
    public function index(Request $request, GetDashboardPageHandler $handler): JsonResponse
    {
        /** for now I am using max and min to avoid errors, but in a real project I would use a validator */
        $page = max(1, (int) $request->query->get('page', 1));
        $pageSize = max(1, min(1000, (int) $request->query->get('pageSize', 50)));
        $orderBy = $request->query->get('orderBy');
        $direction = $request->query->get('direction', 'asc');

        $query = new GetDashboardPageQuery($page, $pageSize, $orderBy ?: null, $direction);

        $items = $handler($query);

        $data = [];
        foreach ($items as $view) {
            $data[] = [
                'id' => $view->id,
                'name' => $view->name,
                'value' => $view->value,
                'createdAt' => $view->createdAt->format(\DateTimeInterface::ATOM),
            ];
        }

        return $this->json([
            'page' => $page,
            'pageSize' => $pageSize,
            'total' => 120000,
            'items' => $data,
        ]);
    }

    #[Route('/dashboard/html', name: 'dashboard_html', methods: ['GET'])]
    public function html(Request $request, GetDashboardPageHandler $handler): Response
    {
        /** for now I am using max and min to avoid errors, for now default page is 1 and page size is 50 */
        $page = max(1, (int) $request->query->get('page', 1));
        $pageSize = max(1, min(1000, (int) $request->query->get('pageSize', 50)));
        $orderBy = $request->query->get('orderBy', 'id');
        $direction = $request->query->get('direction', 'asc');

        $query = new GetDashboardPageQuery($page, $pageSize, $orderBy ?: null, $direction);

        $items = $handler($query);

        return $this->render('dashboard/index.html.twig', [
            'page' => $page,
            'pageSize' => $pageSize,
            'orderBy' => $orderBy,
            'direction' => $direction,
            'total' => 120000,
            'items' => $items,
        ]);
    }
}

