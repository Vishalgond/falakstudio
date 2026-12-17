@extends('layout.admin')
@section('admindata')
<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          @if(Session::has('success'))
            <h6 class="text-success" id="success">{{ Session::get('success') }}</h6>
          @endif
          <h6>Data Table</h6>
          <button class="btn btn-secondary addBtn"><a href="{{ route('addCard') }}">Add Card</a></button>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-sm font-weight-bolder opacity-7">#Id</th>
                  <th class="text-uppercase text-secondary text-sm font-weight-bolder opacity-7">Card No.</th>
                  <th class="text-uppercase text-secondary text-sm font-weight-bolder opacity-7 ps-2">Name</th>
                  <th class="text-center text-uppercase text-secondary text-md font-weight-bolder opacity-7">Father Name</th>
                  <th class="text-center text-uppercase text-secondary text-md font-weight-bolder opacity-7">Mother Name</th>
                  <th class="text-center text-uppercase text-secondary text-md font-weight-bolder opacity-7">Email</th>
                  <th class="text-center text-uppercase text-secondary text-md font-weight-bolder opacity-7">Phone</th>
                  <th class="text-center text-uppercase text-secondary text-md font-weight-bolder opacity-7">Card Type</th>
                  <th class="text-center text-uppercase text-secondary text-md font-weight-bolder opacity-7">Photo</th>
                  <th class="text-center text-uppercase text-secondary text-md font-weight-bolder opacity-7">College</th>
                  <th class="text-center text-uppercase text-secondary text-md font-weight-bolder opacity-7">Post</th>
                  <th class="text-center text-uppercase text-secondary text-md font-weight-bolder opacity-7">Address</th>
                  <th class="text-center text-uppercase text-secondary text-md font-weight-bolder opacity-7">Adhaar</th>
                  <th class="text-secondary opacity-7">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($records as $card)
                  <tr>
                    <td class="align-middle">
                      <p class="text-xs font-weight-bold mb-0">{{ $card->id }}</p>
                    </td>
                    <td class="align-middle">
                      <p class="text-xs font-weight-bold mb-0">{{ $card->cardno }}</p>
                    </td>
                    <td class="align-middle text-center text-sm">
                      <p class="text-xs font-weight-bold mb-0">{{ $card->name }}</p>
                    </td>
                    <td class="align-middle text-center text-sm">
                      <span class="text-xs font-weight-bold mb-0">{{ $card->fathername }}</span>
                    </td>
                    <td class="align-middle text-center text-sm">
                      <span class="text-xs font-weight-bold mb-0">{{ $card->mothername }}</span>
                    </td>
                    <td class="align-middle text-center text-sm">
                      <span class="text-xs font-weight-bold mb-0">{{ $card->email }}</span>
                    </td>
                    <td class="align-middle text-center text-sm">
                      <span class="text-xs font-weight-bold mb-0">{{ $card->phone }}</span>
                    </td>
                    <td class="align-middle text-center text-sm">
                      <span class="text-xs font-weight-bold mb-0">{{ $card->cardtype }}</span>
                    </td>
                    <td class="align-middle text-center">
                      <img src="{{ asset('storage/'.$card->photo) }}" class="avatar avatar-sm me-3" alt="user1">
                    </td>
                    <td class="align-middle text-center text-sm">
                      <p class="text-xs font-weight-bold mb-0">{{ $card->college }}</p>
                    </td>
                    <td class="align-middle text-center text-sm">
                      <p class="text-xs font-weight-bold mb-0">{{ $card->post }}</p>
                    </td>
                    <td class="align-middle text-center text-sm">
                      <p class="text-xs font-weight-bold mb-0">{{ $card->address }}</p>
                    </td>
                    <td class="align-middle text-center text-sm">
                      <p class="text-xs font-weight-bold mb-0">{{ $card->adhar }}</p>
                    </td>
                    <td class="align-middle">
                      <a href="{{ route('view-pdf', ['card', $card->id]) }}" class="text-secondary font-weight-bold text-xs ms-2 badge badge-sm bg-gradient-danger" data-toggle="tooltip" data-original-title="Edit user">
                        View Pdf
                      </a>
                      <a href="javascript:;" class="text-secondary font-weight-bold text-xs badge badge-sm bg-gradient-warning" data-toggle="tooltip" data-original-title="Edit user">
                        <form method="POST" action="{{ route('delete', ['card', $card->id]) }}">
                          @csrf
                          <input type="submit" class="d-sm-inline d-none" value="Delete">
                        </form>
                      </a>
                    </td>
                  </tr>
                  @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection