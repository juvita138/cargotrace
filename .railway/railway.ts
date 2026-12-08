import {
    defineRailway,
    github,
    mysql,
    project,
    service,
} from "railway/iac";

export default defineRailway((context) => {
    const database = mysql("cargotrace-mysql");
    const app = service("cargotrace", {
        source: github("juvita138/cargotrace", { branch: "master" }),
        build: "composer install --no-dev --optimize-autoloader && npm ci && npm run build",
        start: "php artisan serve --host 0.0.0.0 --port $PORT",
        preDeploy: "php artisan migrate --force",
        healthcheck: "/up",
        healthcheckTimeout: 120,
        env: {
            APP_NAME: "CargoTrace",
            APP_ENV: "production",
            APP_DEBUG: "false",
            APP_KEY: context.shared.APP_KEY,
            DB_CONNECTION: "mysql",
            DB_URL: database.env.MYSQL_URL,
            SESSION_DRIVER: "database",
            SESSION_SECURE_COOKIE: "true",
            CACHE_STORE: "database",
            QUEUE_CONNECTION: "sync",
        },
    });

    return project("cargotrace", {
        resources: [app, database],
    });
});
