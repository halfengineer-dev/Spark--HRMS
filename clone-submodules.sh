#!/bin/bash 
#**
#* Company: ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
#* Author : Shiv Charan Panjeta < shiv@toxsl.com >
#*

kflag=
while getopts lk: name
do
    case $name in
    k)    kflag=1
          kval="$OPTARG";;
    ?)    printf "Usage: %s: [-l] [-k value] args\n" $0
          exit 2;;
    esac
done
shift `expr $OPTIND - 1`

DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
# extract the list of submodules from .gitmodule

git config -f .gitmodules --get-regexp '^submodule\..*\.path$' |
while read path_key path
do
    url_key=$(echo $path_key | sed 's/\.path/.url/')
    url=$(git config -f .gitmodules --get "$url_key")
	branch_key=$(echo $path_key | sed 's/\.path/.branch/')
    branch=$(git config -f .gitmodules --get "$branch_key")
    echo converting $path  $url  $branch


	mkdir -p $path
	if [ ! -z "$kflag" ]; then
		url=$(echo $url |sed -e  "s/192.168.10.21/oauth2:$kval@192.168.10.21/g");

	fi
	if [ ! -z "$branch" ]; then
		git clone  -b $branch $url  $path
	else
		git clone  $url  $path
	fi 

done
#read -p "Press any key..."
