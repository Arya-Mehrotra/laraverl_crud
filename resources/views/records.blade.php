@extends('master')
@section('title')
Records
@endsection
@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
        <table class="table table-striped table-bordered table-sm">
            <thead class="thead-dark">
                <tr>
                    <th>S.NO</th>
                    <th>Profile Pic</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if($sturecords)
                @php 
                $index=1;
                @endphp
                @foreach($sturecords as $record)
                <tr>
                    <td>{{$index}}</td>
                    <td><img src="storage/app/pic/{{$record->pic}}" height="50px" width="50px" alt=""></td>
                    <td>{{$record->first_name}} {{$record->last_name}}</td>
                     <td>{{$record->email}}</td>
                     <td>{{$record->phone}}</td>
                     <td>
                    <button class="btn btn-default btn-sm" title="View Details"><i class="fas fa-eye"></i></button>|
                    <a href="{{url('update')}}/{{$index}}" class="btn btn-success btn-sm" title="Edit Details"><i class="fas fa-edit"></i></a>|
                    <button class="btn btn-danger btn-sm" title="Delete Record"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                   @php($index++)
                @endforeach
                @endif
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection