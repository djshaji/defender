# Defender
This is a little script I use to auto block bots. Anything that triggers a 404 or 403 is added to firewallD's block list ipset. 

>In the age of cg-nats and dynamic IPs and what not, we only add IPs to firewallD's _runtime_ block list
>
### How to use

- Copy the 404.php script to somewhere in your /var/www directory
- Add a new block list ipset to firewallD

  `firewall-cmd --permanent --new-ipset=blacklist --type=hash:ip`
- Add the firewalld file to the /etc/sudoers.d directory (so we can run firewall-cmd without being root)
- Add the following line to the apache config (/etc/httpd/httpd.conf or somewhere in /etc/httpd/conf.d/)
  ```
  Alias /block /var/www/404.php
  ErrorDocument 404 /block
  ErrorDocument 403 /block
```
- You're done!

### Note: Do not use this on a remote VM. You could lock yourself out. Only use this on a physical machine you have access to.
