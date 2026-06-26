<?php

namespace App\Http\Controllers;

use App\Repositories\H5PContentRepository;

class DashboardController extends Controller
{
    public function __construct(
        private readonly H5PContentRepository $repository
    ) {}

    public function index()
    {
        $contents = $this->repository->getLatestByUser(auth()->id(), 6);
        $total = $this->repository->getByUser(auth()->id(), 1)->total();

        return view('dashboard', compact('contents', 'total'));
    }
}
