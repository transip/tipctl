<?php

namespace Transip\Api\CLI\Command;

class Field
{
    public const OPTIONAL = ' (optional)';

    public const CUSTOMER_NAME = 'CustomerName';
    public const CUSTOMER_NAME__DESC = 'The account name of the customer';
    public const CANCELTIME = 'CancelTime';
    public const CANCELTIME__DESC = 'Cancellation time, either ‘end’ or ‘immediately’';
    public const AVAILABILITY_ZONE = 'AvailabilityZone';
    public const AVAILABILITY_ZONE__DESC = 'The region name where this product should be created (find by <fg=yellow>availabilityzones:getall</>)';

    public const DOMAIN_NAME = 'DomainName';
    public const DOMAIN_NAME__DESC = 'The domain name';
    public const DOMAIN_NAMES = 'DomainNames';
    public const DOMAIN_NAMES__DESC = 'DomainNames (comma seperated)';
    public const DOMAIN_TRANSFER_LOCK = 'TransferLock';
    public const DOMAIN_TRANSFER_LOCK__DESC = 'Transfer Lock (true|false)';

    public const DOMAIN_NAMESERVERS = 'Nameservers';
    public const DOMAIN_NAMESERVERS__DESC = 'Nameserver hostnames (comma separated)';

    public const VERIFICATION_ID = 'VerificationId';
    public const VERIFICATION_ID__DESC = 'The id of the domain verification (find by <fg=yellow>domain:verification:getall</>)';
    public const VERIFICATION_DOMAIN_NAME = 'domainName';
    public const VERIFICATION_DOMAIN_NAME__DESC = 'Only show verifications of this domain name';
    public const VERIFICATION_STATUSES = 'statuses';
    public const VERIFICATION_STATUSES__DESC = 'Only show verifications with these statuses (comma separated: cancelled, failed, pending, success)';

    public const DOMAIN_COMPANY_NAME = 'companyName';
    public const DOMAIN_COMPANY_NAME__DESC = 'Name of the company';
    public const DOMAIN_SUPPORT_EMAIL = 'supportEmail';
    public const DOMAIN_SUPPORT_EMAIL__DESC = 'Public email shown in the branding';
    public const DOMAIN_COMPANY_URL = 'companyUrl';
    public const DOMAIN_COMPANY_URL__DESC = 'Website of the company';
    public const DOMAIN_TERMS_OF_USAGE_URL = 'termsOfUsageUrl';
    public const DOMAIN_TERMS_OF_USAGE_URL__DESC = 'URL to the terms of usage doc';
    public const DOMAIN_BANNER_LINE_1 = 'bannerLine1';
    public const DOMAIN_BANNER_LINE_2 = 'bannerLine2';
    public const DOMAIN_BANNER_LINE_3 = 'bannerLine3';

    public const DOMAIN_CONTACT_TYPE = 'type';
    public const DOMAIN_CONTACT_TYPE__DESC = 'Contact type registrant|administrative|technical';
    public const DOMAIN_FIRST_NAME = 'firstName';
    public const DOMAIN_FIRST_NAME__DESC = 'First Name';
    public const DOMAIN_LAST_NAME = 'lastName';
    public const DOMAIN_LAST_NAME__DESC = 'Last Name';
    public const DOMAIN_COMPANY_KVK = 'companyKvk';
    public const DOMAIN_COMPANY_KVK__DESC = 'Company Chamber of Commerce number';
    public const DOMAIN_COMPANY_TYPE = 'CompanyType';
    public const DOMAIN_COMPANY_TYPE__DESC = 'Company type: BV|BVI/O|COOP|CV|EENMANSZAAK|KERK|NV|OWM|REDR|STICHTING|VERENIGING|VOF|BEG|BRO|EESV|ANDERS';
    public const DOMAIN_STREET = 'street';
    public const DOMAIN_STREET__DESC = 'Street name';
    public const DOMAIN_NUMBER = 'number';
    public const DOMAIN_NUMBER__DESC = 'Street number';
    public const DOMAIN_POSTAL_CODE = 'postalCode';
    public const DOMAIN_POSTAL_CODE__DESC = 'Postal Code';
    public const DOMAIN_CITY = 'city';
    public const DOMAIN_CITY__DESC = 'City';
    public const DOMAIN_PHONE_NUMBER = 'phoneNumber';
    public const DOMAIN_PHONE_NUMBER__DESC = 'PhoneNumber';
    public const DOMAIN_FAX_NUMBER = 'faxNumber';
    public const DOMAIN_FAX_NUMBER__DESC = 'Fax Number';
    public const DOMAIN_EMAIL = 'email';
    public const DOMAIN_EMAIL__DESC = 'EmailAddress';
    public const DOMAIN_COUNTRY = 'country';
    public const DOMAIN_COUNTRY__DESC = 'Country';

    public const DOMAIN_AUTH_CODE = 'AuthCode';
    public const DOMAIN_AUTH_CODE__DESC = 'Authentication code for transfer';

    public const DOMAIN_ZONE_FILE = 'Zone';
    public const DOMAIN_ZONE_FILE__DESC = 'Whole DNS Zone for domain';

    public const DNS_ENTRY_NAME = 'Name';
    public const DNS_ENTRY_NAME__DESC = 'The name of the DNS Record';
    public const DNS_ENTRY_EXPIRE = 'Expire';
    public const DNS_ENTRY_EXPIRE__DESC = 'TTL of the DNS Record';
    public const DNS_ENTRY_TYPE = 'Type';
    public const DNS_ENTRY_TYPE__DESC = 'DNS Record type';
    public const DNS_ENTRY_CONTENT = 'Content';
    public const DNS_ENTRY_CONTENT__DESC = 'The content of the DNS Record';

    public const DNSSEC_ENTRY_KEYTAG = 'KeyTag';
    public const DNSSEC_ENTRY_KEYTAG__DESC = 'A 5-digit key of the Zonesigner';
    public const DNSSEC_ENTRY_FLAGS = 'Flags';
    public const DNSSEC_ENTRY_FLAGS__DESC = 'The signing key number, either 256 (Zone Signing Key) or 257 (Key Signing Key)';
    public const DNSSEC_ENTRY_ALGORITHM = 'Algorithm';
    public const DNSSEC_ENTRY_ALGORITHM__DESC = 'The algorithm type that is used, 3|5|6|7|8|10|12|13|14';
    public const DNSSEC_ENTRY_PUBLICKEY = 'PublicKey';
    public const DNSSEC_ENTRY_PUBLICKEY__DESC = 'The public key';

    public const TLD = 'TLD';
    public const TLD__DESC = 'Top level domain';

    public const PRODUCT_NAME = 'ProductName';
    public const PRODUCT_NAME__DESC = 'Name of the product (find by <fg=yellow>products:getall</>)';

    public const VPS_NAME = 'VpsName';
    public const VPS_NAME__DESC = 'The name of the vps';

    public const VPS_IDENTIFIER = 'VpsIdentifier';
    public const VPS_IDENTIFIER__DESC = 'The identifier of the vps';
    public const VPS_DESCRIPTION = 'VpsDescription';
    public const VPS_DESCRIPTION__DESC = 'Description of the vps';
    public const VPS_ADDONS = 'Addons';
    public const VPS_ADDONS__DESC = 'Add-on names(more than one comma separated)';
    public const VPS_ADDON = 'AddonName';
    public const VPS_ADDON__DESC = 'Add-on name';
    public const VPS_BACKUP_ID = 'VpsBackupId';
    public const VPS_BACKUP_ID__DESC = 'Id of the backup';
    public const VPS_FIREWALL_DESCRIPTION = 'Description';
    public const VPS_FIREWALL_DESCRIPTION__DESC = 'Description of the Firewall Rule';
    public const VPS_FIREWALL_START_PORT = 'StartPort';
    public const VPS_FIREWALL_START_PORT__DESC = 'StartPort of the Firewall Rule';
    public const VPS_FIREWALL_END_PORT = 'EndPort';
    public const VPS_FIREWALL_END_PORT__DESC = 'EndPort of the Firewall Rule';
    public const VPS_FIREWALL_PROTOCOL = 'Protocol';
    public const VPS_FIREWALL_PROTOCOL__DESC = 'Protocol of the Firewall Rule';
    public const VPS_FIREWALL_WHITELIST = 'Whitelist';
    public const VPS_FIREWALL_WHITELIST__DESC = 'Whitelisted IP\'s or Ranges of the Firewall Rule (comma seperated)';
    public const VPS_SNAPSHOT_DESCRIPTION = 'SnapshotDescription';
    public const VPS_SNAPSHOT_DESCRIPTION__DESC = 'An informative description that describes the snapshot';
    public const VPS_SNAPSHOT_SHOULDSTARTVPS = 'ShouldStartVPS';
    public const VPS_SNAPSHOT_SHOULDSTARTVPS__DESC = 'Should start the VPS right after the snapshot has been taken';
    public const VPS_IPV6Address = 'IPv6Address';
    public const VPS_IPV6Address__DESC = 'An IPv6 Address';
    public const VPS_OS_NAME = 'OperatingSystemName';
    public const VPS_OS_NAME__DESC = 'The name of the operating system to install (find by <fg=yellow>vps:operatingsystem:getall</>)';
    public const VPS_HOSTNAME = 'Hostname';
    public const VPS_HOSTNAME__DESC = 'Hostname is required for preinstallable web controlpanels';
    public const VPS_MULTIPLE_COUNT = 'Amount of VPSs';
    public const VPS_MULTIPLE_COUNT__DESC = 'The amount of VPSs to order';
    public const VPS_SNAPSHOT_NAME = 'SnapshotName';
    public const VPS_SNAPSHOT_NAME__DESC = 'Name of the snapshot';
    public const VPS_DESTINATION_VPS_NAME = 'DestinationVpsName';
    public const VPS_DESTINATION_VPS_NAME__DESC = 'Reverts the snapshot to this VPS.';
    public const VPS_BASE64INSTALLTEXT = 'Base64InstallText';
    public const VPS_BASE64INSTALLTEXT__DESC = 'Base64 encoded preseed / kickstart instructions, when installing unattended';
    public const VPS_SET_LOCK = 'SetLock';
    public const VPS_SET_LOCK__DESC = 'VPS SetLock `true` or `false`';
    public const VPS_USERNAME = 'Username';
    public const VPS_USERNAME__DESC = 'The username you will be able to login with when installing with cloudinit flavour';
    public const VPS_INSTALL_FLAVOUR = 'installFlavour';
    public const VPS_INSTALL_FLAVOUR__DESC = 'The type of installation to use, installer, cloudinit or preinstallable';
    public const VPS_SSH_KEYS = 'SshKeys';
    public const VPS_SSH_KEYS__DESC = 'Add a public sshKey use for authentication with username in a cloudinit installation (use comma to seperate multiple keys)';
    public const VPS_RESCUE_IMAGE_NAME = 'RescueImageName';
    public const VPS_SETTING_NAME = 'SettingName';
    public const VPS_SETTING_DATATYPE = 'DataType';
    public const VPS_SETTING_VALUE = 'Value';
    public const VPS_TARGET_PRODUCT_NAME = 'TargetProductName';
    public const VPS_TARGET_PRODUCT_NAME__DESC = 'Name of the product used by the cloned VPS';
    public const VPS_HASHED_PASSWORD = 'HashedPassword';
    public const VPS_HASHED_PASSWORD__DESC = 'Hashed password for the username when installing with cloudinit flavour';
    public const VPS_ACRONIS_TENANT_ID = 'AcronisTenantId';
    public const VPS_ACRONIS_TENANT_ID__DESC = 'Acronis tenant ID to use during OS installation';
    public const VPS_BACKUP_DESTINATION_VPS_IDENTIFIER = 'DestinationVpsIdentifier';
    public const VPS_BACKUP_DESTINATION_VPS_IDENTIFIER__DESC = 'Reverts the backup to this VPS (name or uuid)';
    public const VPS_USAGE_TYPES = 'Types';
    public const VPS_USAGE_TYPES__DESC = 'Usage types to retrieve (comma separated: cpu,disk,network)';
    public const VPS_USAGE_STARTDATE = 'StartDate';
    public const VPS_USAGE_STARTDATE__DESC = 'Start date in unix timestamp';
    public const VPS_USAGE_ENDDATE = 'EndDate';
    public const VPS_USAGE_ENDDATE__DESC = 'End date in unix timestamp';

    public const PRIVATENETWORK_NAME = 'PrivateNetworkName';
    public const PRIVATENETWORK_NAME__DESC = 'The private network name';
    public const PRIVATENETWORK_DESCRIPTION = 'Description';
    public const PRIVATENETWORK_DESCRIPTION__DESC = 'Description to give to the private network';
    public const PRIVATENETWORK_WAIT_FOR_DELIVERY = 'WaitForDelivery';
    public const PRIVATENETWORK_WAIT_FOR_DELIVERY__DESC = 'Wait and poll until the private network is delivered';

    public const BIGSTORAGE_NAME = 'BigStorageName';
    public const BIGSTORAGE_NAME__DESC = 'The name of the big storage';
    public const BIGSTORAGE_SIZE = 'BigStorageSize';
    public const BIGSTORAGE_SIZE__DESC = 'The size of the big storage in TB’s, please use a multitude of 2. The maximum size is 40';
    public const BIGSTORAGE_HASOFFSITEBACKUPS = 'BigStorageHasOffSiteBackups';
    public const BIGSTORAGE_HASOFFSITEBACKUPS__DESC = 'Whether to order offsite backups, default is true.';
    public const BIGSTORAGE_BACKUPID = 'BigStorageBackupId';
    public const BIGSTORAGE_BACKUPID__DESC = 'ID number of the backup';
    public const BIGSTORAGE_BACKUP_DESTINATION_NAME = 'DestinationBigStorageName';
    public const BIGSTORAGE_BACKUP_DESTINATION_NAME__DESC = 'Reverts the backup to this big storage.';
    public const BIGSTORAGE_DESCRIPTION = 'BigStorageDescription';
    public const BIGSTORAGE_DESCRIPTION__DESC = 'Description of the big storage';
    public const BIGSTORAGE_STARTDATE = 'StartDate';
    public const BIGSTORAGE_STARTDATE__DESC = 'Start date in unix timestamp';
    public const BIGSTORAGE_ENDDATE = 'EndDate';
    public const BIGSTORAGE_ENDDATE__DESC = 'End date in unix timestamp';
    public const BIGSTORAGE_VPS_ATTACH__DESC = 'The name of the VPS to attach the big storage to';
    public const BIGSTORAGE_VPS_AVAILABILITY_ZONE__DESC = 'The name of the availabilityZone where the BigStorage should be created. This parameter can not be used in conjunction with vpsName. If a vpsName is provided as well as an availabilityZone, the zone of the vps is leading';

    public const BLOCKSTORAGE_NAME = 'BlockStorageName';
    public const BLOCKSTORAGE_NAME__DESC = 'The name of the block storage';
    public const BLOCKSTORAGE_TYPE = 'BlockStorageType';
    public const BLOCKSTORAGE_TYPE__DESC = 'The type of the block storage. It can be big-storage or fast-storage.';
    public const BLOCKSTORAGE_SIZE = 'BlockStorageSize';
    public const BLOCKSTORAGE_SIZE__DESC = 'The size of the block storage in KB. Big storages: The minimum size is 2 TiB and storage can be extended with up to maximum of 40 TiB. Make sure to use a multiple of 2 TiB. Note that 2 TiB equals 2147483648 KiB. Fast storages: The minimum size is 10 GiB and storage can be extended with up to maximum of 10000 GiB. Make sure to use a multiple of 10 GiB. Note that 10 GiB equals 10485760 KiB.';
    public const BLOCKSTORAGE_HASOFFSITEBACKUPS = 'BlockStorageHasOffSiteBackups';
    public const BLOCKSTORAGE_HASOFFSITEBACKUPS__DESC = 'Whether to order offsite backups, default is true.';
    public const BLOCKSTORAGE_BACKUPID = 'BlockStorageBackupId';
    public const BLOCKSTORAGE_BACKUPID__DESC = 'ID number of the backup';
    public const BLOCKSTORAGE_BACKUP_DESTINATION_NAME = 'DestinationBlockStorageName';
    public const BLOCKSTORAGE_BACKUP_DESTINATION_NAME__DESC = 'Reverts the backup to this block storage.';
    public const BLOCKSTORAGE_DESCRIPTION = 'BlockStorageDescription';
    public const BLOCKSTORAGE_DESCRIPTION__DESC = 'Description of the block storage';
    public const BLOCKSTORAGE_STARTDATE = 'StartDate';
    public const BLOCKSTORAGE_STARTDATE__DESC = 'Start date in unix timestamp';
    public const BLOCKSTORAGE_ENDDATE = 'EndDate';
    public const BLOCKSTORAGE_ENDDATE__DESC = 'End date in unix timestamp';
    public const BLOCKSTORAGE_VPS_ATTACH__DESC = 'The name of the VPS to attach the block storage to';
    public const BLOCKSTORAGE_VPS_AVAILABILITY_ZONE__DESC = 'The name of the availabilityZone where the BlockStorage should be created. This parameter can not be used in conjunction with vpsName. If a vpsName is provided as well as an availabilityZone, the zone of the vps is leading';

    public const HAIP_NAME = 'HaipName';
    public const HAIP_NAME__DESC = 'The name of the HA-IP';
    public const HAIP_LOADBALANCING_MODE = 'LoadBalancingMode';
    public const HAIP_LOADBALANCING_MODE__DESC = 'The load balancing mode for the haip (roundrobin|cookie|source) are allowed load balancing modes';
    public const HAIP_COOKIE_NAME = 'CookieName';
    public const HAIP_COOKIE_NAME__DESC = 'Name of the cookie used in cookie loadbalancing mode';
    public const HAIP_IP_SETUP = 'IpSetup';
    public const HAIP_IP_SETUP__DESC = 'HA-IP IP setup can be any of (both|noipv6|ipv6to4)';
    public const HAIP_INTERVAL = 'Interval';
    public const HAIP_INTERVAL__DESC = 'The interval must be larger than 2000';
    public const HAIP_WAIT_FOR_DELIVERY = 'WaitForDelivery';
    public const HAIP_WAIT_FOR_DELIVERY__DESC = 'Wait and poll until the HA-IP is delivered';
    public const HAIP_PORT_CONFIGURATION_NAME = 'PortConfigName';
    public const HAIP_PORT_CONFIGURATION_NAME__DESC = 'The name of the PortConfiguration';
    public const HAIP_PORT_CONFIGURATION_SOURCE_PORT = 'SourcePort';
    public const HAIP_PORT_CONFIGURATION_SOURCE_PORT__DESC = 'Incoming portNumber of configuration';
    public const HAIP_PORT_CONFIGURATION_TARGET_PORT = 'TargetPort';
    public const HAIP_PORT_CONFIGURATION_TARGET_PORT__DESC = 'PortNumber to send the traffic to';
    public const HAIP_PORT_CONFIGURATION_MODE = 'Mode';
    public const HAIP_PORT_CONFIGURATION_MODE__DESC = 'The port configuration mode';
    public const HAIP_PORT_CONFIGURATION_SSL_MODE = 'SslMode';
    public const HAIP_PORT_CONFIGURATION_SSL_MODE__DESC = 'The endpoint SSL mode';
    public const HAIP_PORT_CONFIGURATION_ID = 'PortConfigurationId';
    public const HAIP_PORT_CONFIGURATION_ID__DESC = 'The id of the port configuration';
    public const HAIP_DESCRIPTION = 'Description';
    public const HAIP_DESCRIPTION__DESC = 'Description to give to the HA-IP';
    public const HAIP_TLS_MODE = 'TlsMode';
    public const HAIP_TLS_MODE__DESC = '`tls10_11_12`, `tls11_12` or `tls12`';

    public const SSL_CERTIFICATE_ID = 'sslCertificateId';
    public const SSL_CERTIFICATE_ID__DESC = 'Provide the identifier of an existing domain:ssl certificate';
    public const SSL_COMMON_NAME = 'commonName';
    public const SSL_COMMON_NAME__DESC = 'Domain name for which we should issue the certificate';
    public const SSL_CERTIFICATE_PASSPHRASE = 'passphrase';
    public const SSL_CERTIFICATE_PASSPHRASE__DESC = 'Passphrase that the ssl certificate was created with';
    public const SSL_CERTIFICATE_PAGE = 'Page';
    public const SSL_CERTIFICATE_PAGE__DESC = 'The page to look for';
    public const SSL_CERTIFICATE_ITEMS_PER_PAGE = 'ItemsPerPage';
    public const SSL_CERTIFICATE_ITEMS_PER_PAGE__DESC = 'Amount of SSL certificates per page';

    public const TAG_NAME = 'TagName';
    public const TAG_NAME__DESC = 'The tag name';

    public const COLOCATION_NAME = 'coloName';
    public const COLOCATION_NAME__DESC = 'Name of colocation';

    public const IPADDRESS = 'IPAddress';
    public const IPADDRESS__DESC = 'The IP address';
    public const IPADDRESSES = 'IPAddresses';
    public const IPADDRESSES__DESC = 'IpAddresses ipv4 or/and ipv6 (comma separated)';
    public const IPADDRESS_PTR = 'Ptr';
    public const IPADDRESS_PTR__DESC = 'Reverse DNS record';

    public const API_URL = 'apiUrl';
    public const API_LOGIN = 'loginName';
    public const API_PRIVATE_KEY = 'apiPrivateKey';
    public const API_USE_WHITELIST = 'apiUseWhitelist';
    public const SHOW_CONFIG_FILE_PERMISSION_WARNING = 'showConfigFilePermissionWarning';
    public const FORMAT = 'format';
    public const FORMAT__DESC = 'The output format `txt`, `yaml` or `json`';

    public const INVOICE_NUMBER = 'InvoiceNumber';
    public const INVOICE_NUMBER__DESC = 'A unique code that was assigned to your invoice';
    public const PAGE = 'Page';
    public const PAGE__DESC = 'Page of the result set';
    public const ITEMS_PER_PAGE = 'ItemsPerPage';
    public const ITEMS_PER_PAGE__DESC = 'Amount of data you would like visible per page.';

    public const TCP_IPADDRESS = self::IPADDRESS;
    public const TCP_IPADDRESS__DESC = 'IP Address that is monitored';
    public const LABEL = 'Label';
    public const LABEL__DESC = 'Title of the monitor';
    public const PORTS = 'Ports';
    public const PORTS__DESC = 'Ports that are to be monitored (comma separated)';
    public const CHECK_INTERVAL = 'CheckInterval';
    public const CHECK_INTERVAL__DESC = 'Checking interval in minutes (numbers 1-6)';
    public const ALLOWED_TIMEOUTS = 'AllowedTimeouts';
    public const ALLOWED_TIMEOUTS__DESC = 'Allowed time outs (numbers 1-5)';
    public const CONTACT_ID = 'ContactId';
    public const CONTACT_ID__DESC = 'Id number of the contact (find by <fg=yellow>vps:tcpmonitor:contact:getall</>)';
    public const CONTACT_ENABLE_EMAIL = 'EnableEmail';
    public const CONTACT_ENABLE_EMAIL__DESC = 'Send emails to contact (true|false)';
    public const CONTACT_ENABLE_SMS = 'EnableSMS';
    public const CONTACT_ENABLE_SMS__DESC = 'Send SMS text messages to contact (true|false)';
    public const TIME_FROM = 'TimeFrom';
    public const TIME_FROM__DESC = 'Ignore time start from (example `18:00`)';
    public const TIME_TO = 'TimeTo';
    public const TIME_TO__DESC = 'Ignore time end at (example `08:30`)';

    public const CONTACT_NAME = 'Name';
    public const CONTACT_NAME__DESC = 'Name of the contact';
    public const CONTACT_TELEPHONE = 'Telephone';
    public const CONTACT_TELEPHONE__DESC = 'Telephone number of the contact';
    public const CONTACT_EMAIL = 'Email';
    public const CONTACT_EMAIL__DESC = 'Email address of the contact';

    public const READ_ONLY = 'ReadOnly';
    public const READ_ONLY__DESC = 'Whether the token should be read only (true|false)';
    public const TOKEN_END_DATE = 'TokenEndDate';
    public const TOKEN_END_DATE__DESC = "Token end date '10 min', '1 day', '1 week', '1 month'";

    public const SSH_KEY_ID = 'SSHKeyId';
    public const SSH_KEY_ID__DESC = 'SSH key identifier';
    public const SSH_KEY = 'SSHKey';
    public const SSH_KEY__DESC = 'SSH Key';
    public const SSH_KEY_DESCRIPTION = 'Description';
    public const SSH_KEY_DESCRIPTION__DESC = 'SSH key description';
    public const SSH_KEY_IS_DEFAULT = 'isDefault';
    public const SSH_KEY_IS_DEFAULT_DESC = 'Default SSH Key';

    public const LICENSE_ID = 'LicenseId';
    public const LICENSE_ID__DESC = 'License Id';
    public const LICENSE_NAME = 'LicenseName';
    public const LICENSE_NAMES = 'LicenseNames';
    public const LICENSE_NAME__DESC = 'License name';
    public const LICENSE_NAMES__DESC = 'License names separated by a comma';
    public const NEW_LICENSE_NAME = 'NewLicenseName';
    public const NEW_LICENSE_NAME__DESC = 'New license name that you want to switch to';
    public const QUANTITY = 'Quantity';
    public const QUANTITY__DESC = 'Amount';

    public const OPENSTACK_PROJECT_ID = 'ProjectId';
    public const OPENSTACK_PROJECT_ID__DESC = 'Project Id';
    public const OPENSTACK_PROJECT_NAME = 'Name';
    public const OPENSTACK_PROJECT_NAME__DESC = 'Name of the project (will be prefixed with your TransIP username)';
    public const OPENSTACK_PROJECT_DESCRIPTION = 'Description';
    public const OPENSTACK_PROJECT_DESCRIPTION__DESC = 'Description of the project';
    public const OPENSTACK_PROJECT_TYPE = 'Type';
    public const OPENSTACK_PROJECT_TYPE__DESC = 'Type of the project';

    public const OPENSTACK_USER_ID = 'UserId';
    public const OPENSTACK_USER_ID__DESC = 'User Id';
    public const OPENSTACK_USER_USERNAME = 'Username';
    public const OPENSTACK_USER_USERNAME__DESC = 'Username for the user (will be prefixed with your TransIP username)';
    public const OPENSTACK_USER_DESCRIPTION = 'Description';
    public const OPENSTACK_USER_DESCRIPTION__DESC = 'Description for the user';
    public const OPENSTACK_USER_EMAIL = 'Email';
    public const OPENSTACK_USER_EMAIL__DESC = 'Email-address of the user';
    public const OPENSTACK_USER_PASSWORD = 'Password';
    public const OPENSTACK_USER_PASSWORD__DESC = 'Password for the user';
    public const OPENSTACK_TOKEN_ID = 'TokenId';
    public const OPENSTACK_TOKEN_ID__DESC = 'Token Id';

    public const EMAIL_DOMAIN_NAME = 'DomainName';
    public const EMAIL_DOMAIN_NAME__DESC = 'Domain the mailbox is related to';
    public const EMAIL_ADDRESS = 'Email';
    public const EMAIL_ADDRESS__DESC = 'Email addres for the mailbox';
    public const EMAIL_LOCALPART = 'LocalPart';
    public const EMAIL_LOCALPART__DESC = 'Localpart for mailbox';
    public const EMAIL_MAXDISKUSAGE = 'MaxDiskUsage';
    public const EMAIL_MAXDISKUSAGE__DESC = 'Max size of mailbox in MB';
    public const EMAIL_PASSWORD = 'Password';
    public const EMAIL_PASSWORD__DESC = 'Password for mailbox';
    public const EMAIL_MAILBOX_FORWARDTO = 'ForwardTo';
    public const EMAIL_MAILBOX_FORWARDTO__DESC = 'Email address to forward mail to';
    public const EMAIL_FORWARD_ID = 'MailForwardId';
    public const EMAIL_FORWARD_ID__DESC = 'Id of the mailforward';
    public const EMAIL_FORWARD_FORWARDTO = 'ForwardTo';
    public const EMAIL_FORWARD_FORWARDTO__DESC = 'Email address to forward mail to';
    public const EMAIL_MAIL_LIST_ID = 'MailListId';
    public const EMAIL_MAIL_LIST_ID__DESC = 'Id of the mail list';
    public const EMAIL_MAIL_LIST_NAME = 'Name';
    public const EMAIL_MAIL_LIST_NAME__DESC = 'Name of mail list';
    public const EMAIL_MAIL_LIST_ENTRIES = 'Entries';
    public const EMAIL_MAIL_LIST_ENTRIES__DESC = 'Entries of the mail list';

    public const FORWARDING_SERVICE_DOMAIN_NAME = 'DomainName';
    public const FORWARDING_SERVICE_DOMAIN_NAME__DESC = 'The domain name of the forwarding service';
    public const FORWARDING_SERVICE_FORWARD_TO = 'ForwardTo';
    public const FORWARDING_SERVICE_FORWARD_TO__DESC = 'The URL to forward HTTP requests to';
    public const FORWARDING_SERVICE_FORWARD_METHOD = 'ForwardMethod';
    public const FORWARDING_SERVICE_FORWARD_METHOD__DESC = 'The method used to forward HTTP requests: `iframe`, `location` or `movedPermanently`';
    public const FORWARDING_SERVICE_FRAME_TITLE = 'frameTitle';
    public const FORWARDING_SERVICE_FRAME_TITLE__DESC = 'The title of the page, only used when the forward method is `iframe`';
    public const FORWARDING_SERVICE_FRAME_ICON = 'frameIcon';
    public const FORWARDING_SERVICE_FRAME_ICON__DESC = 'The URL of the icon of the page, only used when the forward method is `iframe`';
    public const FORWARDING_SERVICE_FORWARD_EVERYTHING = 'forwardEverything';
    public const FORWARDING_SERVICE_FORWARD_EVERYTHING__DESC = 'Forward request methods, headers and the request path (true|false)';
    public const FORWARDING_SERVICE_FORWARD_SUBDOMAINS = 'forwardSubdomains';
    public const FORWARDING_SERVICE_FORWARD_SUBDOMAINS__DESC = 'Forward subdomains to the same subdomains on the destination (true|false)';
    public const FORWARDING_SERVICE_EMAIL_FORWARD_TO = 'EmailForwardTo';
    public const FORWARDING_SERVICE_EMAIL_FORWARD_TO__DESC = 'The email address to forward email for the domain name to';

    public const OPERATING_SYSTEM_FILTER_ADDONS = 'addons';
    public const OPERATING_SYSTEM_FILTER_ADDONS__DESC = 'List of additonal vps addons that will be added to the vps';

    public const ACTION_UUID = 'actionUuid';
    public const ACTION_UUID__DESC = 'The uuid of the action';
    public const ACTION_PROGRESS = 'showProgress';
    public const ACTION_PROGRESS_DESC = 'Wait for the action to finish and show progress if applicable';
    public const ACTION_WAIT = 'waitForAction';
    public const ACTION_WAIT_DESC = 'Wait for the action to finish and show metadata if applicable';
    public const ACTION_POLL_TIME = 'pollRetryTime';
    public const ACTION_POLL_TIME_DESC = 'Allows you to set a poll time in seconds';

    public const INCLUDE = 'include';
    public const INCLUDE__DESC = 'Data to include in the response';

    public const CONFIG_FILE = 'configFile';
    public const CONFIG_FILE__DESC = 'The config file path';
}
