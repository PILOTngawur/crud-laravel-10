<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    //define properti
    public $status;
    public $message;
    public $resource;

    /**
     * __construct
     *
     * @param  mixed $status
     * @param  mixed $message
     * @param  mixed $resource
     * @return void
     */
    public function __construct($status, $message, $resource)
    {
        parent::__construct($resource);
        $this->status  = $status;
        $this->message = $message;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
{
    $data = $this->resource;

    // jika data adalah pagination
    if ($data instanceof \Illuminate\Pagination\AbstractPaginator) {
        $data->getCollection()->transform(function ($post) {
            $post->image = asset('storage/posts/' . $post->image);
            return $post;
        });
    }

    // jika data adalah single object
    if ($data instanceof \App\Models\Post) {
        $data->image = asset('storage/posts/' . $data->image);
    }

    return [
        'success' => $this->status,
        'message' => $this->message,
        'data'    => $data
    ];
}

}
