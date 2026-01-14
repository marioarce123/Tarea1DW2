@extends('layout.layout')

@section('titulo', 'Acerca de')

@section('contenido')

<style>
    .about-container {
        max-width: 750px;
        margin: 40px auto;
        background: white;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        font-family: "Segoe UI", Tahoma, sans-serif;
        color: #2c3e50;
    }

    .about-title {
        font-size: 32px;
        margin-bottom: 15px;
        font-weight: bold;
        text-align: center;
        color: #364d8c;
    }

    .about-text {
        font-size: 18px;
        line-height: 1.6;
        text-align: justify;
        color: #444;
    }

    .about-box {
        margin-top: 25px;
        padding: 20px;
        background: #eef4ff;
        border-left: 5px solid #3b82f6;
        border-radius: 8px;
        font-size: 16px;
    }
</style>

<div class="about-container">
    <h2 class="about-title">Acerca de Nosotros</h2>

    <p class="about-text">
        Esta es una página informativa creada
        Nuestro objetivo es ofrecer un diseño agradable,
        limpio y fácil de leer, proporcionando una experiencia visual armoniosa dentro del sitio web
    </p>

    <div class="about-box">
        <strong>¿Qué encontrarás aquí?</strong>
        <br><br>
        - Información clara y bien presentada<br>
        - Un diseño moderno y agradable a la vista<br>
        - Contenido estructurado para mejorar la experiencia del usuario<br>
        - Implementación sencilla usando Blade en Laravel<br>
    </div>
</div>
@endsection
