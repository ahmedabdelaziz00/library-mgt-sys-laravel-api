<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Http\Requests\StoreBorrowingRequest;
use App\Http\Requests\UpdateBorrowingRequest;
use App\Http\Resources\BorrowingResource;
use Illuminate\Database\Eloquent\Attributes\Boot;

use function Symfony\Component\Clock\now;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['book', 'member'])->paginate(10);
        return BorrowingResource::collection($borrowings);
    }

    public function store(StoreBorrowingRequest $request)
    {
        $borrowing = Borrowing::create($request->validated());

        return response()->json([
            'data' => new BorrowingResource($borrowing),
            'message' => 'Borrowing created successfully'
        ], 201);
    }

    public function show(Borrowing $borrowing)
    {
        return new BorrowingResource($borrowing->load(['book', 'member']));
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'borrowed') {
            return response()->json([
                'message' => 'Book has already been returned'
            ], 422);
        }

        $borrowing->update([
            'returned_date' => now(),
            'status' => 'returned'
        ]);

        $borrowing->book->returnBook();

        $borrowing->load(['book', 'member']);

        return new BorrowingResource($borrowing);
    }

    public function overDue()
    {
        $overDueBorrowings = Borrowing::with(['book', 'member'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->get();

        Borrowing::where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->update(['status' => 'overdue']);

        return BorrowingResource::collection($overDueBorrowings);
    }
}
