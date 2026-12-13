# CS3SP: Cross-Site Quizzing
To run this application, please do the following:

- copy .env.example to .env
- set your database settings as required
- set `secure` to be either `true` or `false`
- run `docker compose up --build -d` - the database and required tables will be setup automatically
- open localhost:8081 and verify the set table name has the `scores` and `users` tables. if not, import `cs3sp.sql` into the required database
- access XS-Q via localhost:8080

Please note that any updates to .env (including `secure`) will require a full application restart via `docker compose down` for the changes to take effect.

Please note that `--build` is only required the first time starting the application. `docker compose up -d` is suitable after.

## Acknowledgements
The backend of this application (namely the docker setup) was forked from https://github.com/czekster/starter-kit