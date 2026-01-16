<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Filters\Var1\WorkerFilter;
use App\Http\Requests\Worker\IndexRequest;
use App\Http\Requests\Worker\StoreRequest;
use App\Http\Requests\Worker\UpdateRequest;

class WorkerController extends Controller
{
    public function index(IndexRequest $request){
    
        $data = $request->validated();


       $workerQuery=Worker::query();

       $filter= new WorkerFilter($data);
       $filter->applyFilter($workerQuery);
        $workers= $workerQuery->paginate(4);
        
        return view('worker.index',compact('workers'));
       

       
        
    }
    public function show(Worker $worker){
        
   
        return view('worker.show',compact('worker'));
    }

    // index-все элементы
    // show- 1 элемент

    // create- страница с созданием
    // store- сама логика создания

    // edit- страница с редактированием
    // update - логи с обновлением

    // delete

    public function create(){
        // $worker=[
        //     'name'=>'mark',
        //     'surname'=>'markus',
        //     'email'=>'mark@mail.ru',
        //     'age'=>20,
        //     'description'=>'I am mark',
        //     'is_married'=> false,
        // ];
        // Worker::create($worker);
        return view('worker.create');
    }
    public function store(StoreRequest $request){

        Gate::authorize('create', Worker::class);
        // $worker=[
        //     'name'=>'mark',
        //     'surname'=>'markus',
        //     'email'=>'mark@mail.ru',
        //     'age'=>20,
        //     'description'=>'I am mark',
        //     'is_married'=> false,
        // ];
        // Worker::create($worker);
        $data= $request->validated();
        $data['is_married']= isset($data['is_married']);
        Worker::create($data);
        return redirect()->route('worker.index');
    }

    public function edit(Worker $worker){
        Gate::authorize('update', $worker);
   
        return view('worker.edit',compact('worker'));
    }
    public function update(UpdateRequest $request,Worker $worker){
        Gate::authorize('update', $worker);
        $data= $request->validated();
        $data['is_married']= isset($data['is_married']);

        $worker->update( $data);

        return redirect()->route('worker.show',$worker->id);
    }
    public function destroy(Worker $worker){
        Gate::authorize('delete', $worker);
        $worker->delete();
        return redirect()->route('worker.index');
    }
}

