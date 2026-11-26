<form action="{{ route('leads.store', app()->getLocale()) }}" method="POST" class="consult-form">
    @csrf
    <input type="hidden" name="source" value="{{ $source ?? 'consultation' }}" />
    <div class="row g-3">
        <div class="col-md-6">
            <input type="text" name="name" class="form-control" placeholder="{{ __('Name') }}" value="{{ old('name') }}" required />
        </div>
        <div class="col-md-6">
            <input type="email" name="email" class="form-control" placeholder="{{ __('Email') }}" value="{{ old('email') }}" required />
        </div>
        <div class="col-md-6">
            <input type="text" name="phone" class="form-control" placeholder="{{ __('Phone') }}" value="{{ old('phone') }}" />
        </div>
        <div class="col-md-6">
            <textarea name="message" class="form-control" rows="1" placeholder="{{ __('Message') }}">{{ old('message') }}</textarea>
        </div>
        <div class="col-12">
            <button type="submit" class="theme-btn">{{ __('Submit') }}</button>
        </div>
    </div>
    @if($errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</form>
