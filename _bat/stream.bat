: Batch file to start VLC automatically streaming
: TV channels

cd "c:\Program Files\VideoLAN\VLC"

"c:\Program Files\VideoLAN\VLC\vlc.exe" dshow:// :dshow-vdev="Hauppauge WinTV 88x Video Capture" :dshow-adev="Realtek AC97 Audio" :dshow-size="384x288" :dshow-tuner-channel="220"" :sout="#transcode{vcodec=mp2v,vb=3072,scale=1,acodec=mpga,ab=192,channels=2}:duplicate{dst=std{access=http,mux=ts,dst=192.168.2.10:1234}}"
