# 使用一个官方PHP运行时作为基础镜像，并安装FPM
FROM php:8.2-fpm-bullseye AS php_base

# 安装系统依赖和PHP扩展（请根据您的需要修改）
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        libzip-dev \
        unzip \
        && \
    docker-php-ext-install zip pdo_mysql && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*

# 安装Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 设置工作目录
WORKDIR /var/www/html

# 复制Composer定义文件并安装依赖（利用Docker缓存层）
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-autoloader --no-scripts --no-progress

# 复制项目所有文件
COPY . .

# 执行Composer自动加载优化
RUN composer dump-autoload --optimize

# 使用一个轻量级的Nginx镜像来服务PHP文件
FROM nginx:1.23-alpine AS web_server

# 从PHP镜像中复制应用代码
COPY --from=php_base /var/www/html /var/www/html

# 复制自定义的Nginx配置文件
COPY ./vercel/nginx.conf /etc/nginx/conf.d/default.conf

# 暴露端口
EXPOSE 80

# 启动Nginx
CMD ["nginx", "-g", "daemon off;"]