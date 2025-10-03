@extends('layouts.app')

@section('content')
<h2>Verify New Agents</h2>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Agency</th>
            <th>Authorized Person</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($recruiters as $recruiter)
        <tr>
            <td>{{ $recruiter->id }}</td>
            <td>{{ $recruiter->agency_name }}</td>
            <td>{{ $recruiter->authorized_name }}</td>
            <td>{{ $recruiter->email }}</td>
            <td>{{ $recruiter->mobile_number }}</td>
            <td>
                <form action="{{ route('admin.approveAgent', $recruiter->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                </form>
                <form action="{{ route('admin.rejectAgent', $recruiter->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
