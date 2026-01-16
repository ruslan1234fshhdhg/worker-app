<?php

namespace App\Http\Controllers\API;

use App\Models\Worker;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Worker\StoreRequest;
use App\Http\Resources\WorkerResource;

class WorkerController extends Controller
{
    public function index(){

        $workers=Worker::all();

        return WorkerResource::collection($workers);
    }
    public function show(Worker $worker){

        $workers=Worker::all();

        return WorkerResource::make($worker)->resolve();
    }
    public function store(StoreRequest $request){

        $data=$request->validated();

        $worker=Worker::create($data);

        return WorkerResource::make($worker)->resolve();
        
    }
    public function update(Worker $worker,StoreRequest $request){

        $data=$request->validated();

        $worker->update($data);
        $worker->fresh();
        return WorkerResource::make($worker)->resolve();
        
    }
    public function destroy(Worker $worker){

        $worker->delete( );
        return response()->json([
            'message'=>'worker was deleted'
        ]);
        
    }
}
