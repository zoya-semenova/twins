#!/usr/bin/env bash

ansible-vault encrypt  inventories/prod/group_vars/prod.yml --ask-vault-password
