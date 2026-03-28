@extends('Backend.layout.master')

@section('contents')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">I-T PROPERTY</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.agent.index') }}">Agents</a></li>
                        <li class="breadcrumb-item active">Add Agent</li>
                    </ol>
                </div>
                <h4 class="page-title">Add Agent</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.agent.store') }}" method="POST" enctype="multipart/form-data">
                        @include('Backend.agent._form', ['submitLabel' => 'Create Agent'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
