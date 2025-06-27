# Configurations

## Increasing file upload size

-   Copy upload.ini file to apache conf folder
    `sudo mv /path/to/upload.ini /etc/php/8.3/apache2/conf.d/99-upload.ini`

-   Restart apache server

    ```
    sudo systemctl restart apache2

    # or sudo service apache2 restart
    ```

-   Verify that PHP is loading it

    ```
    php --ini


    # or php -i | grep -E

    ```
