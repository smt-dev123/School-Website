const api = useApi();

export const getSlide = async () => {
  const res = await api("slide");
  return res;
};

export const getSlideId = async (id: string) => {
  const res = await api(`slide/${id}`);
  return res;
};
