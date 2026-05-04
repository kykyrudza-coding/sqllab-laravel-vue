<?php

namespace App\Support;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Http\Resources\JsonApi\AnonymousResourceCollection as JsonApiResourceCollection;
use Illuminate\Http\Resources\JsonApi\JsonApiRequest;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;
use Illuminate\Support\Collection;
use JsonSerializable;

final class ApiResponse
{
    public static function success(
        mixed $data = null,
        int $status = 200,
        array $meta = []
    ): JsonResponse
    {
        $payload = [
            'status' => 'success',
            'data' => self::resolveData($data),
        ];

        if ($meta !== []) {
            $payload['meta'] = $meta;
        }

        return response()->json($payload, $status);
    }

    public static function error(
        string $message,
        int $status = 422,
        array $errors = []
    ): JsonResponse
    {
        $payload = [
            'status' => 'error',
            'message' => $message,
        ];

        if ($errors !== []) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }

    private static function resolveData(
        mixed $data
    ): mixed
    {
        if ($data instanceof JsonApiResource) {
            $resolved = $data->resolve(request());

            return self::resolveData($resolved['data'] ?? $resolved);
        }

        if ($data instanceof JsonApiResourceCollection) {
            return self::resolveData(
                $data->resolve(JsonApiRequest::createFrom(request()))
            );
        }

        if ($data instanceof JsonResource) {
            return self::resolveData($data->resolve(request()));
        }

        if ($data instanceof Collection) {
            return self::resolveData($data->all());
        }

        if ($data instanceof Arrayable) {
            return self::resolveData($data->toArray());
        }

        if ($data instanceof JsonSerializable) {
            return self::resolveData($data->jsonSerialize());
        }

        if (! is_array($data)) {
            return $data;
        }

        return array_map(
            static fn (mixed $value): mixed => self::resolveData($value),
            $data
        );
    }
}
