FROM phpmyadmin/phpmyadmin:latest

# Disable arbitrary server connections
ENV PMA_ARBITRARY=0

EXPOSE 80
