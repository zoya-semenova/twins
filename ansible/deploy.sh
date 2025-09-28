#!/usr/bin/env bash

ansible-playbook ./playbook.yml -i inventories/prod/  -t deploy,copy_project --ask-vault-password
