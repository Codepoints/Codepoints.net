FROM ubuntu:26.04

WORKDIR /app

ENV NODE_ENV=production

ENV TZ=Europe/Berlin

RUN <<EOF
apt-get update && \
DEBIAN_FRONTEND=noninteractive \
apt-get install -y \
  php8.5 \
  php8.5-cli \
  php8.5-zip \
  php8.5-xml \
  php8.5-mbstring \
  php8.5-intl \
  php8.5-mysql \
  php8.5-imagick \
  git \
  make \
  nodejs \
  npm \
  zip \
&& rm -rf /var/lib/apt/lists/*
EOF

COPY --from=composer:2.11.3 /usr/bin/composer /usr/local/bin/composer

COPY --chmod=755 dev/create-release.sh /usr/local/bin/create-release.sh

ENTRYPOINT [ "/usr/local/bin/create-release.sh" ]
