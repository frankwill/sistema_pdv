<?php

namespace PDV\Api\Presentation\Shoppings;

use PDV\Api\Domain\Shoppings\ShoppingsRepository;
use PDV\Api\Presentation\Http\Response\Response;
use DateTimeImmutable;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class SalesController implements RequestHandlerInterface
{

  public function __construct(private ShoppingsRepository $shoppingsRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $parameters = $request->getAttribute('parsedBody', []);
    if (!is_array($parameters)) {
      return Response::json('Invalid body params', 400);
    }

    try {
      $startDate = !empty($parameters['startDate'])
        ? new DateTimeImmutable($parameters['startDate'])
        : null;

      $endDate = !empty($parameters['endDate'])
        ? new DateTimeImmutable($parameters['endDate'])
        : null;
    } catch (\PDOException $exception) {
      return Response::json('Invalid date format', 400);
    }

    if ($startDate && $endDate && $startDate > $endDate) {
      return Response::json(
        'startDate must be before or equal to endDate',
        400
      );
    }

    $sales = $this->shoppingsRepository->sales(
      $startDate,
      $endDate
    );
    return Response::json('Vendas recentes encontradas', 200, $sales);
  }
}
