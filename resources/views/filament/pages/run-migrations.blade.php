<x-filament-panels::page>
    <div class="max-w-3xl space-y-4 text-sm text-gray-600 dark:text-gray-300">
        <p>
            Use this after a deployment that includes database migrations. Only an admin can run
            this action, and the database migration starts only after you confirm the backup dialog.
        </p>
        <p>
            The action creates and verifies a compressed MySQL backup in private application storage
            before it runs <code>php artisan migrate --force</code>. After migrations succeed, it runs
            <code>php artisan optimize</code>.
        </p>
        <p>
            Backups older than 30 days are removed after the new backup has been created successfully.
            If backup creation or verification fails, migrations do not run. The new backup is kept if
            migrations or optimization fails.
        </p>
        <p>
            The server must provide <code>mysqldump</code>, <code>gzip</code>, and <code>/bin/bash</code>,
            and PHP must allow <code>proc_open</code>. If any requirement is unavailable, the action
            stops without running migrations.
        </p>
    </div>
</x-filament-panels::page>
