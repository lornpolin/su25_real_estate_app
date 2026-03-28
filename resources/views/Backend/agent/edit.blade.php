@extends('Backend.layout.master')

@section('contents')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">I-T PROPERTY</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.agent.index') }}">Agents</a></li>
                        <li class="breadcrumb-item active">Edit Agent</li>
                    </ol>
                </div>
                <h4 class="page-title">Edit Agent</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.agent.update', $agent) }}" method="POST" enctype="multipart/form-data">
                        @method('PUT')
                        @include('Backend.agent._form', ['submitLabel' => 'Update Agent'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
