@extends('back-end.layouts.main')

@section('content')
<section class="main_content dashboard_part large_header_bg">
    <div class="main_content_iner">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-lg-12">
                    <div class="white_card card_height_100 mb_30">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <div class="main-title">
                                    <h3 class="m-0">Edit Timeline Project: {{ $project->customer->name }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <form method="POST" action="{{ route('projects.timeline.update', $project->id) }}">
                                @csrf
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Nama Timeline</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($timelines as $timeline)
                                            <tr>
                                                <td>{{ $timeline->timeline->timeline }}</td>
                                                <td>
                                                    <select name="statuses[{{ $timeline->id }}]" class="form-control">
                                                        <option value="Not Started" {{ $timeline->status == 'Not Started' ? 'selected' : '' }}>Not Started</option>
                                                        <option value="In Progress" {{ $timeline->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                                        <option value="Completed" {{ $timeline->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                                    </select>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
                                <a href="{{ route('projects.index') }}" class="btn btn-secondary mt-3">Kembali</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
