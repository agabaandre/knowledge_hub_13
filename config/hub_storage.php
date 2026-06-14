<?php

return [
    'host_data_root' => env('HUB_HOST_DATA_ROOT', '/var/khubdata'),
    'drivers' => [
        'internal' => 'Internal (application or host path)',
        's3' => 'Amazon S3 (or S3-compatible)',
        'gcs' => 'Google Cloud Storage',
        'azure' => 'Azure Blob Storage',
        'sharepoint' => 'Microsoft SharePoint',
        'sftp' => 'SFTP',
    ],
    'content_prefixes' => [
        'publications' => 'uploads/publications',
        'publication_summaries' => 'uploads/publications/summaries',
        'forums' => 'uploads/forums',
        'users' => 'uploads/users',
    ],
];
