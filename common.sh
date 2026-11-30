#!/bin/bash

#colors
red=$(tput setaf 1)
green=$(tput setaf 2)
nc=$(tput sgr0)

function ok() {
  echo -e "$green$1$nc"
}

function fail() {
  echo -e "$red$1$nc"
}
