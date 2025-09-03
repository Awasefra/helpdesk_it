<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ApiResource extends JsonResource
{
    protected bool $status;
    protected int $code;
    protected string $message;
    protected bool $isPaginate;

    /**
     * ApiResource constructor.
     */
    public function __construct(bool $status, int $code, string $message, $resource)
    {
        parent::__construct($resource);
        $this->status      = $status;
        $this->code        = $code;
        $this->message     = $message;
    }

    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $response = [
            'meta' => [
                'code'    => $this->code,
                'message' => $this->message,
            ],
            'data' => $this->resource,
        ];

        return $response;
    }
}
