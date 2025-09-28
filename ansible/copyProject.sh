#!/usr/bin/env bash

ansible-playbook ./playbook.yml -i inventories/prod/  -t copy_project --ask-vault-password
