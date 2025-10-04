@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>{{ isset($service) ? 'Edit service' : 'Add service' }}</h5>
  </div>
  <div class="card-body">
    <br>
    @include('components/alert')
    <form action="{{ isset($service) ? route('service.update', $service->id) : route('service.store') }}" method="POST"
      enctype="multipart/form-data">
      @csrf
      @if (isset($service))
      @method('PUT')
      @endif

      {{-- Name --}}
      <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $service->name ?? '') }}" required>
      </div>


      {{-- Type --}}
      <div class="mb-3">
        <label>Type</label>
        <select name="type" class="form-control" required>
          <option value="">Select Type</option>
          @php
          $types = [
          'jds',
          'js',
          'radiant',
          'rescheck',
          'plumbing',
          'electrical',
          'architecture',
          'material',
          ];

          $routeMap = [
          'jds' => 'manual-jds',
          'js' => 'manual-js',
          'radiant' => 'radiant-design',
          'rescheck' => 'rescheck',
          'plumbing' => 'plumbing-design',
          'electrical' => 'electrical',
          'architecture' => 'architecture',
          'material' => 'materialTakeoff',
          ];
          @endphp

          @foreach ($types as $type)
          <option value="{{ $type }}" {{ old('type', $service->type ?? '') == $type ? 'selected' : '' }}>
            {{ ucfirst($type) }}
          </option>
          @endforeach
        </select>
      </div>

      {{-- Description --}}
      <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"
          rows="4">{{ old('description', $service->description ?? '') }}</textarea>
      </div>

      {{-- Image --}}
      <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" accept="image/*" class="form-control">
        @if (isset($service) && $service->image)
        <div class="mt-2">
          <img src="{{ asset( $service->image) }}" alt="service Image" width="120">
        </div>
        @endif
      </div>

      {{-- Buttons --}}
      <button class="btn btn-success mt-3">{{ isset($service) ? 'Update' : 'Save' }}</button>
      <a href="{{ route('service.index') }}" class="btn btn-secondary mt-3">Cancel</a>
    </form>
  </div>
</div>
@endsection