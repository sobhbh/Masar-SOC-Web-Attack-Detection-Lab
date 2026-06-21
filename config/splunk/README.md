# Splunk Configuration

The original lab ran Splunk Enterprise locally on the same Kali Linux VM as Apache.

- Splunk path: `/opt/splunk`
- Web interface: port `8000`
- Apache access log: `/var/log/apache2/access.log`
- Apache error log: `/var/log/apache2/error.log`

`inputs.conf.example` shows a portfolio-friendly example for local file monitoring.

After configuring the input, verify ingestion:

```spl
index=masar_lab source="/var/log/apache2/access.log"
| stats count by host source sourcetype
```

Then generate a normal request to the application and confirm that the event appears.
