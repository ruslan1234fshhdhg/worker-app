@extends("layout.main")

@section('content')
Index page 
<hr>

@can('create',\App\Models\Worker::class)
<div>
    <a href="{{ route('worker.create')}}">Добавить</a>
</div>
@endcan


</br> 
<div>
  <form action="{{route('worker.index')}}">
    <input type="text" name="name" placeholder="name" value="{{ request()->get('name')}}">
    <input type="text" name="surname" placeholder="surname" value="{{ request()->get('surname')}}">
    <input type="text" name="email" placeholder="email" value="{{ request()->get('email')}}">
    <input type="number" name="from" placeholder="from" value="{{ request()->get('from')}}">
    <input type="number" name="to" placeholder="to" value="{{ request()->get('to')}}">
    <input type="text" name="description" placeholder="description" value="{{ request()->get('description')}}">
    <input id="is_married" type="checkbox" name="is_married" {{request()->get('is_married')==="on"?"checked":""}}>
    <label for="is_married">Is Married</label>
    <input type="submit" >
    <a href="{{route('worker.index')}}">Сбросить</a>

  </form> 
</br>
<hr> 
</div>  
 @foreach ( $workers as $worker )
     
      
        <div>Name: {{ $worker->name}}</div>
        <div>Surname: {{ $worker->surname}}</div>
        <div>Email: {{ $worker->email}}</div>
        <div> Age: {{ $worker->age}}</div>
        <div> Descriprion: {{ $worker->description}}</div>
        <div> Is married: {{ $worker->is_married}}</div>
        <div>
            <a href="{{ route('worker.show',$worker->id)}}">Посмотреть</a>
        </div>
        @can('update',$worker)
        <div>
            <a href="{{ route('worker.edit',$worker->id)}}">Редактировать</a>
        </div>
        @endcan
        @can('delete',$worker)
        <div>
            <form action="{{ route('worker.destroy',$worker->id)}}" method="post">
                @csrf
                @method('Delete')
                <input type="submit" value="Удалить">
            </form>
            
        </div>
        @endcan
     <hr>

 @endforeach  
 <div class="my-nav">
    {{$workers->withQueryString()->links()}}
 </div>
@endsection
