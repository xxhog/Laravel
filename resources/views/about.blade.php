@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <!-- Заголовок -->
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold text-primary">О нашей аптеке</h1>
                <p class="lead">Мы заботимся о вашем здоровье и предоставляем только качественные лекарства и услуги.</p>
            </div>

            <!-- Карточки преимуществ -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Качество">
                        <div class="card-body">
                            <h5 class="card-title">Качество</h5>
                            <p class="card-text">Только сертифицированные препараты от проверенных производителей.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Быстрая доставка">
                        <div class="card-body">
                            <h5 class="card-title">Быстрая доставка</h5>
                            <p class="card-text">Мы доставляем заказы максимально быстро и аккуратно по вашему адресу.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Поддержка">
                        <div class="card-body">
                            <h5 class="card-title">Поддержка</h5>
                            <p class="card-text">Наши специалисты всегда готовы ответить на ваши вопросы и помочь с выбором.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Текстовое описание -->
            <div class="bg-light p-4 rounded shadow-sm">
                <h3>Наша миссия</h3>
                <p>Мы стремимся сделать медицинские услуги доступными для каждого, обеспечивая качественные лекарства и заботу о здоровье наших клиентов. Наша команда состоит из опытных фармацевтов и специалистов, которые помогут вам сделать правильный выбор.</p>
                <p>Мы верим, что здоровье — это ценность, и наша цель — сделать его доступным и понятным для всех.</p>
            </div>

        </div>
    </div>
</div>
@endsection