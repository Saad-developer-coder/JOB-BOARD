<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Board{{isset($title) ? "-" :""}}</title>
     <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
   

   
  <main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <!-- Your content -->
        {{ $slot }}
    </div>
  </main>
</div>

</body>
</html>