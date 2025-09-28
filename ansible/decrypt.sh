#!/usr/bin/env bash

ansible-vault decrypt  inventories/prod/group_vars/prod.yml --ask-vault-password
