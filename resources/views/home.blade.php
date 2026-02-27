@extends('layouts.app')

@section('content')

<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mx-auto" style="max-width: 650px;">

            <span class="badge bg-primary rounded-pill px-4 py-2 mb-3">
                Забота о здоровье каждый день
            </span>

            <h1 class="display-5 fw-bold mb-4">
                Онлайн-аптека <br> с быстрой доставкой
            </h1>

            <p class="text-secondary mb-5">
                Лекарственные препараты, витамины и товары для здоровья
                с гарантией качества и доставкой на дом.
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="/catalog" class="btn btn-primary btn-lg shadow-sm">
                    Перейти в каталог
                </a>
                <a href="#" class="btn btn-outline-primary btn-lg">
                    Получить консультацию
                </a>
            </div>

            <div class="mt-5 pt-4">
                <div class="d-flex justify-content-center gap-5 text-muted">

                    <div class="text-center">
                        <div class="fs-2">💊</div>
                        <small>Сертифицированные препараты</small>
                    </div>

                    <div class="text-center">
                        <div class="fs-2">🚚</div>
                        <small>Быстрая доставка</small>
                    </div>

                    <div class="text-center">
                        <div class="fs-2">🩺</div>
                        <small>Профессиональная поддержка</small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
   