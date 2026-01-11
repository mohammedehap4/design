@extends('cms.parent')  
@section('title' , 'categories')
@section('main-title' , 'categories')
@section('breadcrumb-main' , 'categories')
@section('breadcrumb-sub' , 'categories') 
@section('content')
    <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Quick Example</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form method="POST" action="{{route('categories.update', $category->id)}}">  

                @csrf 
                @method('PUT') 
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible" style="margin-top: 8px">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-ban"></i> Alert!</h5> 
                  <ul> 
                    @foreach ($errors->all() as $error)
                        <li>{{$error}}</li>
                    @endforeach
                  </ul>
                  
                @endif 
                  @if (session('message')) 
                  <div class="alert alert-success alert-dismissible" style="margin-top: 8px ">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Alert!</h5>
                  {{session('message')}}
                </div>
                      
                  @endif
                </div> 
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputDesignName">DesignName</label>
                    <input type="text" class="form-control" id="exampleInputDesignName" placeholder="Enter DesignName" name="DesignName" value="{{old('DesignName') ?? $category-> DesignName}}">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputDescrebtion">Descrebtion</label>
                    <input type="text" class="form-control" id="exampleInputDescrebtion" placeholder="Descrebtion" name="Descrebtion" value="{{old('Descrebtion')  ?? $category-> Descrebtion}}">
                  </div>
                </div>
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </form>
            </div>
@endsection