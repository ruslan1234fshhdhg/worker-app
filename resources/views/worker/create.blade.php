@extends("layout.main")

@section('content')
Create page 
<hr> 

    <form action="{{route('worker.store')}}" method="Post">
        @csrf
        <div style="margin-bottom: 15px;"> Имя: <input type="text" name="name" placeholder="name" value="{{ old('name')}}">
        @error('name')
            <div> 
                {{ $message}}
            </div>
        @enderror
        </div>
        <div style="margin-bottom: 15px;"> Фамилия: <input type="text" name="surname" placeholder="surname" value="{{ old('surname')}}">
        @error('surname')
            <div> 
                {{ $message}}
            </div>
        @enderror
        </div>
        <div style="margin-bottom: 15px;"> Почта: <input type="email" name="email" placeholder="email" value="{{ old('email')}}">
        @error('email')
            <div> 
                {{ $message}}
            </div>
        @enderror
        </div>
        <div style="margin-bottom: 15px;"> Возраст: <input type="number" name="age" placeholder="age" value="{{ old('age')}}">
        @error('age')
            <div> 
                {{ $message}}
            </div>
        @enderror
        </div>
        <div style="margin-bottom: 15px;"> <textarea name="description" placeholder="description">{{ old('description')}}</textarea>
        @error('description')
            <div> 
                {{ $message}}
            </div>
        @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <input type="checkbox" {{ old('is_married')=="on"?"checked":""}} name="is_married">
            <label for="is_married"> Is married</label>
            @error('is_married')
            <div> 
                {{ $message}}
            </div>
        @enderror
        </div>
        <div style="margin-bottom: 15px;"><input type="submit" value="Добавить"></div>
    </form>    
</div>
</div>

@endsection