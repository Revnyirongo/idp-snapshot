<?php
$config = [
  "baseurlpath"            => "/simplesaml/",
  "secretsalt"             => "devsalt1234567890",
  "auth.adminpassword"     => "admin",
  "technicalcontact_email" => "root@localhost",
  "enable.saml20-idp"      => true,
  "admin.protectmetadata"  => false,
  "module.enable"          => ["saml"=>true,"exampleauth"=>true,"sanitycheck"=>true],
  "session.cookie.secure"  => false,
  "debug"                  => true,
];
return $config;
