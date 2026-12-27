<header class="w-full h-auto p-2 mb-6 rounded shadow sm:grid sm:grid-rows-1 sm:grid-flow-col sm:w-full sm:h-[120px] sm:p-2 sm:rounded sm:shadow sm:border sm:border-gray-900 bg-white">
    <article class="mb-4 sm:mb-0 px-2 flex flex-col items-center sm:items-start w-full">
        <!-- Navigator Path -->
        <div class="hidden sm:flex justify-end sm:justify-start w-full gap-4">
            <a href="index.php" class="text-slate-600 hover:underline">Home</a> >
            <p class="text-sm font-medium text-neutral-900"><?= htmlspecialchars($title) ?></p>
        </div>

        <h1 class="text-center sm:text-left text-3xl font-semibold mt-4">
            <?= htmlspecialchars($title) ?>
        </h1>
        <p class="text-center sm:text-left font-semibold text-gray-700">
            Klinik Kesihatan Daerah Besut Terengganu
        </p>
    </article>
    <article class="hidden sm:flex flex-col items-end justify-start w-full">
        <div class="bg-slate-50 border border-black rounded px-2 py-1 font-semibold">
            <p><?= htmlspecialchars($userDetails['name']) ?></p>
        </div>
        <div class="bg-amber-300 text-amber-900 border border-black rounded px-2 py-1 mt-1 font-medium">
            <p><?= htmlspecialchars($userDetails['description']) ?></p>
        </div>
    </article>
</header>
