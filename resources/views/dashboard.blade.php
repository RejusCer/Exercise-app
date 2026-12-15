@extends("layouts.main")

@section("content")
<div class="flex justify-center">
    <div class="max-w-[998px] px-4 w-full">

        <div class="flex flex-col lg:flex-row gap-3 lg:gap-0 w-full justify-between">
            <div class="w-full lg:w-[30%] lg:pr-[24px]">
                <div class="border-[1px] exe-gray-border rounded-[8px] p-[24px] flex flex-col gap-[16px]">
                    <span id="modal-btn-1" class="link-box-button">Pridėti pratimų planų</span>
                </div>
            </div>
            <div class="w-full lg:w-[70%]">
                <div>
                    <h3 class="mb-[24px]">Pratimų planai</h3>

                    <div class="exercise-day-holder">
                        @if ($exercise_day_plans->count() > 0)
                            @foreach ($exercise_day_plans as $plan)
                                <x-exerciseDayItem :plan="$plan" />
                            @endforeach
                        @else
                            <div>Planų nėra</div>
                        @endif

                </div>
            </div>
        </div>

    </div>
</div>

{{-- modal --}}
<div id="modal-container-1" class="modal-container hide">
    <div id="modal-exit-1" class="modal-cover"></div>
    <div class="modal-content">
        <form class="main-theme-form" action="{{route('exerciseDay.store')}}" method="post">
            @csrf

            <div class="form-input-holder">
                <div class="input-label">Plano pavadinimas:</div>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="" required>
                @error("name")
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-input-holder">
                <div class="input-label">Slugas:</div>
                <input type="text" id="slug" name="slug" value="{{ old('slug') }}" placeholder="" required>
                @error("slug")
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <button class="mt-[24px] store-btn" type="submit">Pridėti</button>
        </form>
    </div>
</div>
@endsection
