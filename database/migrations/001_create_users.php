<?php

/** Example migration using portable SQL for the bundled SQLite demo. */
return new class {
    public function up(): void
    {
        db()->execute('CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, email TEXT NOT NULL UNIQUE)');
    }

    public function down(): void
    {
        db()->execute('DROP TABLE IF EXISTS users');
    }
};
