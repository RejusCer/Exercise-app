<a class="exercise-day-item" href={{ route("ExerciseDay.show", $plan->slug ?: $plan->id) }}>
    <div class="flex justify-between">
        <h4 class="font-bold">{{ $plan->name }}</h4>
        <div>{{ $plan->exercises->count() }} pratimai</div>
    </div>

    <div class="absolute bottom-0 left-0 w-full px-[24px] pb-[24px] flex flex-col-reverse sm:flex-row justify-between items-center">
        <div>Atnaujinta: {{ $plan->updated_at->format("d M Y") }}</div>
        <div class="text-[14px] flex gap-2">
            <div class="font-bold exe-red-text">Pir</div>
            <div class="">Antr</div>
            <div class="font-bold exe-red-text">Tr</div>
            <div class="">Ket</div>
            <div class="font-bold exe-red-text">Pen</div>
            <div class="">Šeš</div>
            <div class="font-bold exe-red-text">Sek</div>
        </div>
    </div>
</a>
