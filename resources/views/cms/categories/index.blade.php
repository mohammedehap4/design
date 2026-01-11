@extends('cms.parent')  
@section('title' , 'Design')
@section('main-title' , 'Design')
@section('breadcrumb-main' , 'Design')
@section('breadcrumb-sub' , 'All') 
@section('style')
      <!-- SweetAlert2 -->
  <link rel="stylesheet" href="{{asset('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css')}}">
@endsection
@section('content')
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Categories</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 10px">ID</th>
                      <th>Name Design</th>
                      <th> Descrebtion</th>
                      <th> Count</th>

                      <th style="width: 40px">Seeting</th>
                    </tr>
                  </thead>
                  <tbody>
                   @foreach ( $categories as $category )
                       <tr>
                        <td> {{$loop->index +1}}</td>
                        <td> {{$category->DesignName}}</td>
                        <td> {{$category->Descrebtion}}</td>
                        <td> {{$category->designs_count}}</td>
                        <td><div class="btn-group">
                        <a type="button" href="{{route('categories.edit', $category->id)}}" class="btn btn-info">
                         <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display: inline-block;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger"  onclick="return confirm('هل أنت متأكد من الحذف؟')">
        <i class="fa-solid fa-trash"></i>
    </button>
</form>
                        
                      </div></td>
                       </tr>
                   @endforeach
                   
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-right">
                  <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                  <li class="page-item"><a class="page-link" href="#">1</a></li>
                  <li class="page-item"><a class="page-link" href="#">2</a></li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                  <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                </ul>
              </div>
            </div>
            

            
           
        </div>
       
        <!-- /.row -->
      
      </div><!-- /.container-fluid -->
    </section>
@endsection 
@section('scripts')
    <!-- SweetAlert2 -->
<script src="{{asset('assets/plugins/sweetalert2/sweetalert2.min.js')}}"></script> 
<script>
    document.addEventListener('DOMContentLoaded', function (event) {
        var Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        @if (session('status'))
            Toast.fire({
                icon: 'success',
                title: '{{ session('message') }}'
            });
        @endif
    });
</script>
@endsection