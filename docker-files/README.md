# Docker

Used the [Laradock](https://github.com/laradock/laradock) as a git [submodule](https://git-scm.com/book/en/v2/Git-Tools-Submodules).

## Install

Follow the instructions step by step.

### Containers

Run the following command in the project root directory.

```shell
git submodule update --init
```

### Settings

Copy all files from the `docker-files/settings` folder to the `docker`.

Go into the `docker` folder and rename one of environment file `.env.native_osx`, `.env.windows` or `.env.linux` to `.env` according to your operating system.

### Host

Add the following text to the `hosts` file on your computer.

```
127.0.0.1 admin.meta-force.test
```

### Build & start

Run the following commands in the `docker` folder.

```shell
docker-compose build
```

```shell
docker-compose up -d
```

## MySQL

### Export

Create a database dump. An example command is below, you should change it.

```shell
/opt/homebrew/Cellar/mysql-client/8.0.33/bin/mysqldump defaultdb --complete-insert --result-file=/Volumes/Job/MF/admin/docker-files/dumps/Development__Remote_-2023_05_31_10_04_23-dump.sql --lock-tables --set-gtid-purged=OFF --user=doadmin --host=new-demo-do-user-11322563-0.b.db.ondigitalocean.com --port=25060
```

### Import

Create the `backups` directory.

```shell
docker exec -it meta-force-admin_mysql mkdir /var/backups
```

Copy a database dump to the MySQL container.

```shell
sudo docker cp _DUMP_PATH_ meta-force-admin_mysql:/var/backups
```

Go into the MySQL container.

```shell
docker exec -it meta-force-admin_mysql bash
```

Dump a database.

```shell
mysql -u default -p default < /var/backups/_DUMP_NAME_
```
