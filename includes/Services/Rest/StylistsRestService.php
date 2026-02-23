<?php

namespace WP_Moda\Services\Rest;

use WP_Moda\Services\Database\StylistRepsRepository;
use WP_Moda\Services\Rest\BaseRestService;

class StylistsRestService extends BaseRestService
{
    public function __construct(private readonly StylistRepsRepository $stylistRepsRepository)
    {
        $this->resourceName = '/stylists';
    }

    /**
     * @inheritDoc
     */
    public function registerRoutes(): void
    {
        register_rest_route($this->namespace, $this->resourceName, [
            [
                'methods' => 'GET',
                'callback' => [$this, 'getStylists'],
                'permission_callback' => [$this, 'checkPermission']
            ],
            [
                'methods' => 'POST',
                'callback' => [$this, 'createStylist'],
                'permission_callback' => [$this, 'checkPermission']
            ]
        ]);
    }

    public function getStylists(WP_REST_Request $request): WP_REST_Response
    {
        $data = $this->stylistRepsRepository->getAll();

        if (!$data) {
            return $this->error('No stylists found');
        }

        return $this->success();
    }
}
