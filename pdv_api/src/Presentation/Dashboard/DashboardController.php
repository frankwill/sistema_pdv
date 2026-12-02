<?php

namespace PDV\Api\Presentation\Dashboard;

use PDV\Api\Domain\Dashboard\DashboardRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class DashboardController implements RequestHandlerInterface
{
  public function __construct(private DashboardRepository $repository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $summary = $this->repository->summary();
    $recentSales = $this->repository->recentSales();
    $inventoryAlerts = $this->repository->inventoryAlerts();

    $data = [
      'summary'  => $summary,
      'recentSales' => $recentSales,
      'inventoryAlerts' => $inventoryAlerts
    ];

    return Response::json('Informações do dashboard encontradas', 200, $data);
  }
}
