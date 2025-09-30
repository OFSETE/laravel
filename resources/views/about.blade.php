<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }} - Sobre</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
        <header class="bg-white dark:bg-gray-800 shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-semibold">{{ config('app.name', 'Laravel') }}</h1>
                    </div>
                    <nav class="flex items-center space-x-4">
                        <a href="{{ url('/') }}" class="text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">Início</a>
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">Login</a>
                        @endauth
                    </nav>
                </div>
            </div>
        </header>

        <main class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-8">
                        <h1 class="text-3xl font-bold mb-6">Sobre o Sistema</h1>
                        
                        <div class="prose dark:prose-invert max-w-none">
                            <p class="text-lg mb-6">
                                Este é um sistema desenvolvido com Laravel, um dos frameworks PHP mais populares e robustos do mercado.
                            </p>

                            <h2 class="text-2xl font-semibold mb-4">Tecnologias Utilizadas</h2>
                            <ul class="list-disc pl-6 mb-6 space-y-2">
                                <li><strong>Laravel {{ app()->version() }}</strong> - Framework PHP para desenvolvimento web</li>
                                <li><strong>PHP {{ PHP_VERSION }}</strong> - Linguagem de programação server-side</li>
                                <li><strong>Tailwind CSS</strong> - Framework CSS para estilização</li>
                                <li><strong>Alpine.js</strong> - Framework JavaScript leve</li>
                                <li><strong>Vite</strong> - Ferramenta de build moderna</li>
                                <li><strong>Laravel Breeze</strong> - Kit de autenticação</li>
                            </ul>

                            <h2 class="text-2xl font-semibold mb-4">Funcionalidades</h2>
                            <ul class="list-disc pl-6 mb-6 space-y-2">
                                <li>Sistema de autenticação completo</li>
                                <li>Dashboard personalizado</li>
                                <li>Gerenciamento de perfil de usuário</li>
                                <li>Design responsivo e moderno</li>
                                <li>Suporte a modo escuro</li>
                                <li>Validação e segurança avançadas</li>
                            </ul>

                            <h2 class="text-2xl font-semibold mb-4">Informações do Sistema</h2>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <strong>Versão do Laravel:</strong> {{ app()->version() }}
                                    </div>
                                    <div>
                                        <strong>Versão do PHP:</strong> {{ PHP_VERSION }}
                                    </div>
                                    <div>
                                        <strong>Ambiente:</strong> {{ app()->environment() }}
                                    </div>
                                    <div>
                                        <strong>Timezone:</strong> {{ config('app.timezone') }}
                                    </div>
                                </div>
                            </div>

                            <p class="text-gray-600 dark:text-gray-400">
                                Desenvolvido como exemplo de aplicação Laravel moderna com as melhores práticas de desenvolvimento.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>