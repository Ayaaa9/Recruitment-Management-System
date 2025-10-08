#!/bin/bash
isExistHttps = `pgrep nginx`
if [[ -n  $isExistHttps ]]; then
    service nginx stop
fi
