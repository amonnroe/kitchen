<?php

namespace App\Controllers;

use App\Libraries\KitchenCatalog;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * @var \CodeIgniter\Session\Session
     */
    protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->session = service('session');
        if (! $this->session->has('cart')) {
            $this->session->set('cart', []);
        }
    }

    protected function render(string $view, array $data = []): string
    {
        $cart = $this->session->get('cart') ?? [];
        $cartCount = array_sum(array_map(static fn(array $item): int => (int) ($item['qty'] ?? 0), $cart));

        $shared = [
            'categories' => KitchenCatalog::categories(),
            'cartCount' => $cartCount,
            'currentUser' => $this->session->get('user'),
            'searchQuery' => (string) ($this->request->getGet('q') ?? ''),
            'selectedCategory' => (string) ($this->request->getGet('kategori') ?? ''),
        ];

        return view($view, array_merge($shared, $data));
    }
}
