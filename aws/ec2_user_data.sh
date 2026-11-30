#!/bin/bash
# ============================================================================
# EC2 User Data Bootstrap Script (Amazon Linux 2023)
# Launch Template: mytemp (lt-044230961a5744a86)
# Instance Type: t3.micro | Region: eu-north-1 (Stockholm)
# ============================================================================

dnf update -y
dnf install -y httpd php php-mysqlnd php-mbstring mariadb105

systemctl start httpd
systemctl enable httpd

usermod -a -G apache ec2-user
chown -R ec2-user:apache /var/www
chmod 2775 /var/www
find /var/www -type d -exec chmod 2775 {} \;
find /var/www -type f -exec chmod 0664 {} \;
