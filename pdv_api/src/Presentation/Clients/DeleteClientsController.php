<?php

namespace PDV\Api\Presentation\Clients;

use PDV\Api\Domain\Clients\ClientsRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class DeleteClientsController implements RequestHandlerInterface
{

  public function __construct(private ClientsRepository $clientsRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $parameters = $request->getQueryParams();
    if(!is_array($parameters) || empty($parameters)) {
      return Response::json('Invalid query params', 400);
    }

    $id = filter_var($parameters['id'], FILTER_VALIDATE_INT);

    $result = $this->clientsRepository->delete($id);

    if(!$result) {
      return Response::json('Não foi possivel deletar este cliente no momento', 400);
    }

    return Response::json('Cliente deletado com sucesso', 200);
  }
}
