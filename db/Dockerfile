FROM mariadb:11
RUN apt-get update && apt-get install -y --no-install-recommends iptables \
 && rm -rf /var/lib/apt/lists/*
COPY fw.sh /usr/local/bin/fw.sh
RUN chmod +x /usr/local/bin/fw.sh
ENTRYPOINT ["/usr/local/bin/fw.sh"]
CMD ["mariadbd"]
