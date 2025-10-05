FROM phpmyadmin/phpmyadmin:latest

# Default environment (can be overridden by Render)
ENV PMA_ARBITRARY=0

EXPOSE 80
