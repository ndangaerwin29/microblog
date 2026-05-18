<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MicroBlog</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex items-center justify-center">

        <div class="bg-white shadow-lg rounded-xl p-10 w-full max-w-md text-center">

            <h1 class="text-4xl font-bold text-blue-500 mb-4">
                MicroBlog
            </h1>

            <p class="text-gray-600 mb-8">
                Exprimez-vous et suivez les sujets qui vous passionnent.
            </p>

            <div class="flex justify-center gap-4">

                <a href="/login"
                   class="bg-blue-500 text-white px-6 py-3 rounded-lg">

                    Login

                </a>

                <a href="/register"
                   class="bg-gray-800 text-white px-6 py-3 rounded-lg">

                    Register

                </a>

            </div>

        </div>

    </div>

</body>

</html>